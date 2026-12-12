<?php 

$tituloPagina = "Detalle";
include __DIR__ . '/../../includes/head.php';
include __DIR__ . '/../../includes/header.php';

if (!empty($producto['imagen']) && file_exists("assets/img/productos/" . $producto['imagen'])) {
    $rutaImagen = "assets/img/productos/" . htmlspecialchars($producto['imagen']);
} else {
    $rutaImagen = "assets/img/productos/default.jpg";
}
?>

<section style="display: flex; gap: 40px; margin-top: 20px; background: white; padding: 25px; border-radius: 8px; border: 1px solid #e2e8f0; max-width: 800px;">
    
    <!-- INICIO DEL BLOQUE REEMPLAZADO (ex líneas 15 a 21) -->
    <div style="flex: 1; text-align: center;">
        <a id="link-foto-principal" href="<?php echo $rutaImagen; ?>" target="_blank" title="Hacé clic para ver la imagen completa">
            <img id="foto-principal"
                 src="<?php echo $rutaImagen; ?>" 
                 alt="<?php echo htmlspecialchars($producto['nombre']); ?>" 
                 style="max-width: 100%; max-height: 400px; object-fit: contain; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); cursor: zoom-in;">
        </a>

        <?php if (!empty($imagenesExtra)): ?>
            <div style="display: flex; justify-content: center; gap: 10px; margin-top: 15px; flex-wrap: wrap;">
                <img src="<?php echo $rutaImagen; ?>" 
                     onclick="cambiarImagenDetalle(this)"
                     class="miniatura-detalle"
                     style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px; cursor: pointer; border: 2px solid #2563eb;">

                <?php foreach ($imagenesExtra as $img): ?>
                    <?php $rutaExtra = "assets/img/productos/" . htmlspecialchars($img['imagen']); ?>
                    <?php if (file_exists($rutaExtra)): ?>
                        <img src="<?php echo $rutaExtra; ?>" 
                             onclick="cambiarImagenDetalle(this)"
                             class="miniatura-detalle"
                             style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px; cursor: pointer; border: 2px solid #cbd5e1;">
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <!-- FIN DEL BLOQUE REEMPLAZADO -->

    <div style="flex: 1.2; display: flex; flex-direction: column; justify-content: center;">
        <h2 style="font-size: 24px; margin-bottom: 10px;"><?php echo htmlspecialchars($producto['nombre']); ?></h2>
        
        <p style="margin: 8px 0; font-size: 15px;">
            <strong>Categoría:</strong> 
            <span><?php echo htmlspecialchars($producto['categoria']); ?></span>
        </p>
        
        <p style="margin: 8px 0; font-size: 15px;">
            <strong>Rareza:</strong> 
            <span style="text-transform: uppercase; color: #b45309; font-weight: bold; background: #fef3c7; padding: 2px 8px; border-radius: 4px;">
                <?php echo htmlspecialchars($producto['rareza']); ?>
            </span>
        </p>

        <p style="margin: 8px 0; font-size: 15px;">
            <strong>Stock:</strong> 
            <span style="color: #16a34a; font-weight: bold;"><?php echo $producto['stock']; ?> unidades</span>
        </p>

        <h3 style="font-size: 28px; color: #0f172a; margin: 20px 0 15px 0;">
            $<?php echo number_format($producto['precio'], 2); ?>
        </h3>

        <button type="button" 
                class="btn btn-primary"
                onclick="agregarProducto(<?php echo $producto['id']; ?>, '<?php echo addslashes($producto['nombre']); ?>', <?php echo $producto['precio']; ?>, <?php echo $producto['stock']; ?>)">
            🛒 Agregar al Carrito
        </button>

        <?php if (!empty($producto['descripcion'])): ?>
            <div class="mt-4 pt-3 border-top">
                <h5 class="fs-6 text-uppercase text-muted mb-2">------------------------ Descripción ------------------------</h5>
                <p class="mb-0" style="white-space: pre-line;"><?php echo htmlspecialchars($producto['descripcion']); ?></p>
            </div>
        <?php endif; ?>
    </div>

</section>

<script>
function cambiarImagenDetalle(miniatura) {
    document.getElementById('foto-principal').src = miniatura.src;
    document.getElementById('link-foto-principal').href = miniatura.src;

    document.querySelectorAll('.miniatura-detalle').forEach(function(img) {
        img.style.borderColor = '#cbd5e1';
    });
    miniatura.style.borderColor = '#2563eb';
}
</script>

<?php 
include __DIR__ . '/../../includes/footer.php'; 

?>