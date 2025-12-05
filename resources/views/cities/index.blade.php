<?php $__env->startSection('title','Ciudades'); ?>
<?php $__env->startSection('content'); ?>
  <h2>Ciudades registradas</h2>

  <div class="grid">
    <div>
      <ul id="cities-list">
        <?php $__currentLoopData = $cities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <li style="margin-bottom:6px">
            <a href="#" class="city-link" data-id="<?php echo e($city->id); ?>"><?php echo e($city->name); ?></a>
          </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </ul>
    </div>

    <div>
      <div id="weather-widget" style="display:none;" class="card">
        <h3 id="city-name"></h3>
        <p id="weather-desc"></p>
        <p>Temperatura: <strong id="temp"></strong> °C</p>
        <p>Viento: <strong id="wind"></strong> m/s</p>
        <p>Lluvia: <strong id="rain"></strong></p>
        <div id="icon"></div>
      </div>
    </div>
  </div>

  <script>
  document.querySelectorAll('.city-link').forEach(link=>{
    link.addEventListener('click', async (e)=>{
      e.preventDefault();
      const id = link.dataset.id;
      const w = document.getElementById('weather-widget');
      try {
        const res = await fetch(`/api/weather/${id}`);
        if (!res.ok) throw new Error('Error en petición');
        const data = await res.json();
        document.getElementById('city-name').textContent = data.name;
        document.getElementById('weather-desc').textContent = data.weather?.[0]?.description ?? '';
        document.getElementById('temp').textContent = data.main?.temp ?? '--';
        document.getElementById('wind').textContent = data.wind?.speed ?? '--';
        document.getElementById('rain').textContent = (data.rain ? (data.rain['1h'] || data.rain['3h'] || 0)+' mm' : '0 mm');
        // icon
        const iconCode = data.weather?.[0]?.icon;
        if (iconCode) {
          document.getElementById('icon').innerHTML = `<img src="https://openweathermap.org/img/wn/${iconCode}@2x.png" alt="icon">`;
        }
        w.style.display = 'block';
      } catch(err) {
        alert('No se pudo obtener el clima.');
      }
    });
  });
  </script>

<?php $__env->stopSection(); ?>
