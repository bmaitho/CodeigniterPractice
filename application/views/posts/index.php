<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Posts</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
</head>
<body class="p-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Posts</h3>
    <div>
      <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('dashboard') ?>">Dashboard</a>
      <button id="btnAdd" class="btn btn-primary btn-sm">Add Post</button>
    </div>
  </div>

  <table id="postTable" class="table table-striped table-bordered">
    <thead><tr>
      <th>ID</th><th>Title</th><th>Category</th><th>Status</th><th>Created</th><th>Actions</th>
    </tr></thead>
  </table>

  <div class="modal fade" id="postModal" tabindex="-1">
    <div class="modal-dialog">
      <form id="postForm" class="modal-content" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">Add Post</h5>
          <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        </div>
        <div class="modal-body" id="postFormBody">Loading...</div>
        <div class="modal-footer">
          <button class="btn btn-light" data-dismiss="modal" type="button">Cancel</button>
          <button class="btn btn-primary" type="submit">Save</button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
  <script>
    let table;
    $(function(){
      table = $('#postTable').DataTable({
        ajax: '<?= site_url('posts/list') ?>',
        columns: [
          { data: 'id' },
          { data: 'title' },
          { data: 'category_name' },
          { data: 'status', render: s => s==1 ? 'Published' : 'Draft' },
          { data: 'created_at' },
          { data: null, render: row => `
              <button class="btn btn-sm btn-outline-primary edit" data-id="${row.id}">Edit</button>
              <button class="btn btn-sm btn-outline-danger delete" data-id="${row.id}">Delete</button>`
          }
        ]
      });

      $('#btnAdd').on('click', function(){
        $('#postForm')[0]?.reset();
        $('.modal-title').text('Add Post');
        $('#postFormBody').load('<?= site_url('posts/form') ?>', function(){
          $('#postModal').modal('show');
        });
      });
    });


// Submit Add Post (AJAX + FormData for file)
$(document).on('submit', '#postForm', function(e){
  e.preventDefault();
  const fd = new FormData(this);

  $.ajax({
    url: '<?= site_url('posts/store') ?>',
    method: 'POST',
    data: fd,
    processData: false,
    contentType: false
  })
  .done(function(res){
    if(res.ok){
      $('#postModal').modal('hide');
      $('#postForm')[0].reset();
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
});


// Edit → load prefilled form
$(document).on('click', '.edit', function(){
  const id = $(this).data('id');
  $('.modal-title').text('Edit Post');
  $('#postFormBody').load('<?= site_url('posts/show/') ?>' + id, function(){
    $('#postModal').modal('show');
    $('#postForm').data('post-id', id); // stash id to decide store vs update
  });
});

// One submit for both Add and Edit
$(document).on('submit', '#postForm', function(e){
  e.preventDefault();
  const id = $('#postForm').data('post-id'); // undefined for create
  const fd = new FormData(this);
  const url = id ? '<?= site_url('posts/update/') ?>' + id
                 : '<?= site_url('posts/store') ?>';

  $.ajax({ url, method:'POST', data:fd, processData:false, contentType:false })
   .done(res=>{
     if(res.ok){
       $('#postModal').modal('hide');
       this.reset();
       $('#postForm').removeData('post-id');
       table.ajax.reload(null,false);
     } else if(res.errors){ alert('Fix: '+JSON.stringify(res.errors)); }
     else { alert('Could not save.'); }
   })
   .fail(xhr=>{
     if(xhr.status===422){
       const r = xhr.responseJSON||{};
       alert('Validation: '+JSON.stringify(r.errors||{}));
     } else { alert('Server error'); }
   });
});

$(document).on('click', '.delete', function(){
  const id = $(this).data('id');
  if(!confirm('Delete this post?')) return;
  $.post('<?= site_url('posts/delete/') ?>' + id)
   .done(res => { if(res.ok) table.ajax.reload(null,false); else alert('Delete failed'); })
   .fail(() => alert('Server error'));
});


  </script>
</body>
</html>
