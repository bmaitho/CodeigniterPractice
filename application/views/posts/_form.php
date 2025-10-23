<?php
// Variables available when editing: id, title, body, image_path, status, category_id, categories[]
// When creating, only $categories is set.
?>
<input type="hidden" name="current_image" value="<?= isset($image_path)?html_escape($image_path):'' ?>">

<div class="form-group">
  <label>Title</label>
  <input class="form-control" name="title" value="<?= isset($title)?html_escape($title):'' ?>" required>
</div>

<div class="form-group">
  <label>Category</label>
  <select class="form-control" name="category_id" required>
    <option value="">-- choose --</option>
    <?php foreach($categories as $c): ?>
      <option value="<?= $c['id'] ?>" <?= (isset($category_id) && (int)$category_id===$c['id'])?'selected':'' ?>>
        <?= html_escape($c['name']) ?>
      </option>
    <?php endforeach; ?>
  </select>
</div>

<div class="form-group">
  <label>Body</label>
  <textarea class="form-control" name="body" rows="5" required><?= isset($body)?html_escape($body):'' ?></textarea>
</div>

<?php if(!empty($image_path)): ?>
  <div class="mb-2">
    <small>Current image:</small><br>
    <img src="<?= site_url($image_path) ?>" style="max-width:150px">
  </div>
<?php endif; ?>

<div class="form-group">
  <label>Image (optional)</label>
  <input type="file" name="image" accept="image/*">
  <small class="text-muted d-block">Max 2MB, JPG/PNG only.</small>
</div>

<div class="form-group">
  <label>Status</label>
  <select class="form-control" name="status">
    <option value="1" <?= (isset($status) && (int)$status===1)?'selected':'' ?>>Published</option>
    <option value="0" <?= (isset($status) && (int)$status===0)?'selected':'' ?>>Draft</option>
  </select>
</div>
