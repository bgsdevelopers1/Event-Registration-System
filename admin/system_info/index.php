<?php if ($_settings->chk_flashdata('success')): ?>
<script>
  alert_toast(<?= json_encode($_settings->flashdata('success')) ?>, 'success');
</script>
<?php endif; ?>
<div class="col-lg-12">
  <div class="card card-outline card-primary">
    <div class="card-header">
      <h5 class="card-title">System Information</h5>
    </div>
    <div class="card-body">
      <form action="" id="system-frm">
        <div id="msg" class="form-group"></div>
        <div class="form-group">
          <label for="name" class="control-label">System Name</label>
          <input type="text" class="form-control form-control-sm" name="name" id="name" value="<?= e($_settings->info('name')) ?>">
        </div>
        <div class="form-group">
          <label for="short_name" class="control-label">System Short Name</label>
          <input type="text" class="form-control form-control-sm" name="short_name" id="short_name" value="<?= e($_settings->info('short_name')) ?>">
        </div>
        <div class="form-group">
          <label for="address" class="control-label">Address</label>
          <input type="text" class="form-control form-control-sm" name="address" id="address" value="<?= e($_settings->info('address')) ?>">
        </div>
        <div class="form-group">
          <label for="contact" class="control-label">Contact</label>
          <input type="text" class="form-control form-control-sm" name="contact" id="contact" value="<?= e($_settings->info('contact')) ?>">
        </div>
        <div class="form-group">
          <label for="email" class="control-label">Email</label>
          <input type="email" class="form-control form-control-sm" name="email" id="email" value="<?= e($_settings->info('email')) ?>">
        </div>
        <div class="form-group">
          <label class="control-label">System Logo</label>
          <div class="custom-file">
            <input type="file" class="custom-file-input" id="customFile" name="img" accept="image/png,image/jpeg" onchange="displayImg(this)">
            <label class="custom-file-label" for="customFile">Choose file</label>
          </div>
        </div>
        <div class="form-group d-flex justify-content-center">
          <img src="<?= e(validate_image($_settings->info('logo'))) ?>" alt="Logo" id="cimg" class="img-fluid img-thumbnail">
        </div>
      </form>
    </div>
    <div class="card-footer">
      <button class="btn btn-sm btn-primary" form="system-frm" type="submit">Update</button>
    </div>
  </div>
</div>
<style>
  img#cimg {
    height: 15vh;
    width: 15vh;
    object-fit: cover;
    border-radius: 100%;
  }
</style>
<script>
  function displayImg(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function (e) {
        $('#cimg').attr('src', e.target.result);
      };
      reader.readAsDataURL(input.files[0]);
    }
  }
</script>
