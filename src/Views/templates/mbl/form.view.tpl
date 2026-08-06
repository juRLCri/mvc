<section class="depth-1 px-4 mb-4">
    <h2>{{modeDsc}}</h2>
</section>
<section class="row my-4">

    {{if error_global}}

    <ul class="error">

        {{foreach error_global}}

        <li class="error">
            {{this}}
        </li>

        {{endfor error_global}}

    </ul>
    {{endif error_global}}

    {{with mueble}}

    <form class="col-12 col-m-6 offset-m-3 depth-1 px-4 py-4"
        action="index.php?page=Mbl-MuebleForm&mode={{~mode}}&id={{id_mueble}}"
        method="POST"
        novalidate>

        <div class="row py-2 align-center">

            <label class="col-12 col-m-2 px-1">
                Tipo:
            </label>

            <input type="text"
                name="tipo_mueble"
                required
                class="col-12 col-m-10"
                value="{{tipo_mueble}}">

        </div>

        {{if ~error_tipo_mueble}}

        <div class="row">

            <ul class="error col-12">

                {{foreach ~error_tipo_mueble}}

                <li class="error">
                    {{this}}
                </li>

                {{endfor ~error_tipo_mueble}}

            </ul>

        </div>

        {{endif ~error_tipo_mueble}}

        <div class="row py-2 align-center">


            <label class="col-12 col-m-2 px-1">
                Material:
            </label>


            <input type="text"
                name="material"
                required
                class="col-12 col-m-10"
                value="{{material}}">
        </div>

        {{if ~error_material}}

        <div class="row">

            <ul class="error col-12">


                {{foreach ~error_material}}

                <li class="error">
                    {{this}}
                </li>

                {{endfor ~error_material}}
            </ul>

        </div>

        {{endif ~error_material}}
        <div class="row py-2 align-center">


            <label class="col-12 col-m-2 px-1">
                Color:
            </label>


            <input type="text"
                name="color"
                required
                class="col-12 col-m-10"
                value="{{color}}">


        </div>
        {{if ~error_color}}

        <div class="row">

            <ul class="error col-12">

                {{foreach ~error_color}}

                <li class="error">
                    {{this}}
                </li>

                {{endfor ~error_color}}
            </ul>
        </div>

        {{endif ~error_color}}

        <div class="row py-2 align-center">


            <label class="col-12 col-m-2 px-1">
                Precio:
            </label>


            <input type="number"
                step="0.01"
                name="precio"
                required
                class="col-12 col-m-10"
                value="{{precio}}">


        </div>

        <div class="row py-2 align-center">


            <label class="col-12 col-m-2 px-1">
                Stock:
            </label>


            <input type="number"
                name="cantidad_stock"
                required
                class="col-12 col-m-10"
                value="{{cantidad_stock}}">


        </div>

        <div class="row py-2 align-center my-2 flex-end">


            <input type="hidden"
                name="id_mueble"
                value="{{id_mueble}}">


            <input type="hidden"
                name="mode"
                value="{{~mode}}">


            <button type="submit"
                name="btnGuardar">
                Guardar
            </button>



            <button type="button"
                id="returnBtn"
                class="mx-4">
                Cancelar
            </button>


        </div>


    </form>


    {{endwith mueble}}


</section>

<section>

    <pre>{{prevalue}}</pre>

</section>


<script>

document.addEventListener("DOMContentLoaded", () => {

    document.getElementById("returnBtn")
    .addEventListener("click", (e) => {

        e.preventDefault();

        e.stopPropagation();

        window.location.assign(
            "index.php?page=Mbl-MuebleList"
        );

    });

});

</script>