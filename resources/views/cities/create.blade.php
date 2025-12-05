<?php $__env->startSection('title','Registrar ciudad'); ?>
<?php $__env->startSection('content'); ?>
  <h2>Registrar ciudad colombiana</h2>

  <?php if($errors->any()): ?>
    <div class="card" style="background:#ffe6e6;border-color:#f0a6a6">
      <ul>
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <li><?php echo e($err); ?></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </ul>
    </div>
  <?php endif; ?>

  <form action="<?php echo e(route('cities.store')); ?>" method="POST" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <label>Nombre</label><br>
    <input type="text" name="name" value="<?php echo e(old('name')); ?>" required><br>

    <label>Latitud</label><br>
    <input type="text" name="lat" value="<?php echo e(old('lat')); ?>" required pattern="^-?\d+(\.\d+)?$"><br>

    <label>Longitud</label><br>
    <input type="text" name="lon" value="<?php echo e(old('lon')); ?>" required pattern="^-?\d+(\.\d+)?$"><br>

    <label>Imagen (opcional)</label><br>
    <input type="file" name="image" accept="image/*"><br>

    <button type="submit">Guardar ciudad</button>
  </form>

<?php $__env->stopSection(); ?>
