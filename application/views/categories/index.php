<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Categories</title>

  <!-- Bootstrap + jQuery + DataTables (CDNs for speed) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
</head>
<body class="p-4">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Categories</h3>
    <div>
      <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('dashboard') ?>">Dashboard</a>
      <button id="btnAdd" class="btn btn-primary btn-sm">Add Category</button>
    </div>
  </div>

  <table id="catTable" class="table table-striped table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Status</th>
        <th>Created</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody><!-- filled by JS next step --></tbody>
  </table>

  <!-- Add/Edit Modal -->
  <div class="modal fade" id="catModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <form id="catForm" class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add Category</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="id">
          <div class="form-group">
            <label for="name">Name</label>
            <input class="form-control" id="name" name="name" required minlength="2">
          </div>
          <div class="form-group">
            <label for="status">Status</label>
            <select class="form-control" id="status" name="status">
              <option value="1">Active</option>
              <option value="0">Inactive</option>
            </select>
          </div>
          <small class="text-muted">Client-side validation on; server-side comes next.</small>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save</button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

  <script>
    // Next step we’ll wire AJAX to these endpoints:
    // GET  <?= site_url('categories/list') ?>
    // POST <?= site_url('categories/store') ?>
    // GET  <?= site_url('categories/show/') ?>ID
    // POST <?= site_url('categories/update/') ?>ID
    // POST <?= site_url('categories/toggle/') ?>ID
    // POST <?= site_url('categories/delete/') ?>ID

    $('#btnAdd').on('click', function(){
      $('#catForm')[0].reset();
      $('#id').val('');
      $('#catModal .modal-title').text('Add Category');
      $('#catModal').modal('show');
    });


   // initialise once and reuse
let table;
$(function(){
  table = $('#catTable').DataTable({
    ajax: '<?= site_url('categories/list') ?>',
    columns: [
      { data: 'id' },
      { data: 'name' },
      { data: 'status', render: s => s==1 ? 'Active' : 'Inactive' },
      { data: 'created_at' },
      { data: null, render: row => `
        <button class="btn btn-sm btn-outline-primary edit" data-id="${row.id}">Edit</button>
        <button class="btn btn-sm btn-outline-warning toggle" data-id="${row.id}">
          ${row.status==1?'Deactivate':'Activate'}
        </button>
        <button class="btn btn-sm btn-outline-danger delete" data-id="${row.id}">Delete</button>
      ` }
    ]
  });
});

// jQuery Validate + AJAX submit for Add

// Toggle Active/Inactive
$(document).on('click', '.toggle', function(){
  const id = $(this).data('id');
  $.post('<?= site_url('categories/toggle/') ?>' + id)
    .done(function(res){
      if(res.ok){
        table.ajax.reload(null, false); // refresh; stay on the same page
      }else{
        alert(res.msg || 'Unable to toggle');
      }
    })
    .fail(function(){ alert('Server error'); });
});

// Open Edit modal (prefill)
$(document).on('click', '.edit', function(){
  const id = $(this).data('id');
  $.get('<?= site_url('categories/show/') ?>' + id)
    .done(function(res){
      if(res.ok){
        $('#id').val(res.data.id);
        $('#name').val(res.data.name);
        $('#status').val(res.data.status);
        $('#catModal .modal-title').text('Edit Category');
        $('#catModal').modal('show');
      }else{
        alert(res.msg || 'Not found');
      }
    })
    .fail(function(){ alert('Server error'); });
});

// If the hidden #id has a value, submit to update instead of store
$('#catForm').off('submit').validate({
  submitHandler: function(form, e){
    e.preventDefault();
    const id  = $('#id').val();
    const payload = { name: $('#name').val().trim(), status: $('#status').val() };
    const url = id ? '<?= site_url('categories/update/') ?>' + id
                   : '<?= site_url('categories/store') ?>';

    $.post(url, payload)
      .done(function(res){
        if(res.ok){
          $('#catModal').modal('hide');
          form.reset();
          $('#id').val('');
          table.ajax.reload(null, false);
        }else if(res.errors){
          alert('Fix: ' + JSON.stringify(res.errors));
        }else{
          alert('Could not save.');
        }
      })
      .fail(function(xhr){
        if(xhr.status === 422){
          const r = xhr.responseJSON || {};
          alert('Validation: ' + JSON.stringify(r.errors || {}));
        }else{
          alert('Server error');
        }
      });
  }
});

// Delete
$(document).on('click', '.delete', function(){
  const id = $(this).data('id');
  if(!confirm('Delete this category?')) return;
  $.post('<?= site_url('categories/delete/') ?>' + id)
    .done(function(res){
      if(res.ok) table.ajax.reload(null, false);
      else alert(res.msg || 'Delete failed');
    })
    .fail(function(){ alert('Server error'); });
});







// (We’ll fill the table & submit via AJAX in the next step)
  </script>
</body>
</html>
