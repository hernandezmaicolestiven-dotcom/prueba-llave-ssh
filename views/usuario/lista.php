<form action="" method="post">
    <input type="text" name='nombre' placeholder="Nombre">
    <input type="email" name='correo' placeholder="correo">
    <input type="text" name="rol" placeholder="rol">
    <input type="text" name="telefono" placeholder="telefono">

    <button type="submit">Guardar</button>

</form>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Rol</th>
            <th>Teléfono</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($usuarios as $usuario): ?>
        <tr>
            <td><?php echo $usuario->getId(); ?></td>
            <td><?php echo $usuario->getNombre(); ?></td>
            <td><?php echo $usuario->getCorreo(); ?></td>
            <td><?php echo $usuario->getRol(); ?></td>
            <td><?php echo $usuario->getTelefono(); ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>