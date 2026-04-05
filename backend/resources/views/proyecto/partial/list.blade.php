    <div class="panel panel-default">
        <div class="panel-heading" style="font-size: 20px; margin-bottom: 3px; padding-top: 15px; padding-bottom: 15px;">
            <?php echo $tema; ?>
        </div>
        <div class="list-group">
            <?php $i=1; foreach ($proyectos as $unProyecto): ?>
        <a href="#" class="list-group-item">
          {{ ($i++) ." - ".$unProyecto->tituloProyecto }}
        </a>
            <?php endforeach; ?>
      </div>
    </div>