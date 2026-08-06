<h1>PRUEBA VISTA MUEBLES</h1>
<section>
    <h2>Gestión de Muebles</h2>
</section>

<section class="WWList">

    <table>

        <thead>

            <tr>

                <th>
                    Tipo Mueble
                </th>

                <th>
                    Material
                </th>

                <th>
                    Color
                </th>

                <th>
                    Precio
                </th>

                <th>
                    Stock
                </th>

                <th>
                    <a href="index.php?page=Mbl-MuebleForm&mode=INS">
                        Crear
                    </a>
                </th>

            </tr>

        </thead>


        <tbody>

            {{foreach muebles}}

            <tr>

                <td>
                    {{tipo_mueble}}
                </td>

                <td>
                    {{material}}
                </td>

                <td>
                    {{color}}
                </td>

                <td>
                    {{precio}}
                </td>

                <td>
                    {{cantidad_stock}}
                </td>


                <td>

                    <a href="index.php?page=Mbl-MuebleForm&mode=DSP&id={{id_mueble}}">
                        Mostrar
                    </a>

                    <br />

                    <a href="index.php?page=Mbl-MuebleForm&mode=UPD&id={{id_mueble}}">
                        Editar
                    </a>

                    <br />

                    <a href="index.php?page=Mbl-MuebleForm&mode=DEL&id={{id_mueble}}">
                        Borrar
                    </a>

                </td>


            </tr>

            {{endfor muebles}}

        </tbody>

    </table>

</section>