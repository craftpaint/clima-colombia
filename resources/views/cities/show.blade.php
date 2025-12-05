<?php $__env->startSection('title',$city->name); ?>
<?php $__env->startSection('content'); ?>
  <h2><?php echo e($city->name); ?></h2>
  <p>Lat: <?php echo e($city->lat); ?> | Lon: <?php echo e($city->lon); ?></p>
  <?php if($city->image_path): ?>
    <img src="<?php echo e(asset('storage/'.$city->image_path)); ?>" alt="<?php echo e($city->name); ?>" style="max-width:300px">
  <?php endif; ?>

  <div id="weather-detail" class="card">Cargando clima...</div>

  <script>
    (async function(){
      try{
        const res = await fetch(`/api/weather/<?php echo e($city->id); ?>`);
        if (!res.ok) throw new Error();
        const data = await res.json();
        document.getElementById('weather-detail').innerHTML = `
          <p><strong>${data.weather?.[0]?.description ?? ''}</strong></p>
          <p>Temp: ${data.main?.temp ?? '--'} °C</p>
          <p>Viento: ${data.wind?.speed ?? '--'} m/s</p>
        `;
      }catch(e){ document.getElementById('weather-detail').textContent = 'No se pudo recuperar el clima.' }
    })();
  </script>

<?php $__env->stopSection(); ?>
