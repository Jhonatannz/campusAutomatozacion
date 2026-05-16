<script src="{{asset('librerias/jquery/jquery-3.5.1.min.js')}}"></script>
<script src="{{ asset('librerias/datatables/jquery.dataTables.js') }}"></script>
<script src="{{ asset('librerias/datatables-bs4/js/dataTables.bootstrap4.js') }}"></script>

<script>
    $(function() {
        $('.paginacion').DataTable({
            "paging": true, // Habilita la paginación
            "lengthChange": true, // Permite cambiar la cantidad de registros por página
            "searching": true, // Permite la búsqueda
            "ordering": true, // Permite ordenar por columna
            "info": true, // Muestra la información sobre la cantidad de elementos
            "autoWidth": false, // Deshabilita el ajuste automático de ancho de columna
            "pageLength": 10 // Define la cantidad de elementos por página
             
        });
    });
</script>