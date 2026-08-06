<section class="depth-1 px-4 mb-4">
    <h2>{{modeDsc}}</h2>
</section>
<section class="row my-4">
    {{if error_global}}
    <ul class="error">
        {{foreach error_global}}
        <li class="error">{{this}}</li>
        {{endfor error_global}}
    </ul>
    {{endif error_global}}
    {{with resultado}}
    <form class="col-12 col-m-6 offset-m-3 depth-1 px-4 py-4"
        action="index.php?page=Mnt-Resultform&mode={{~mode}}&id={{id}}" method="POST" novalidate>
        <div class="row py-2 align-center">
            <label class="col-12 col-m-2 px-1">Equipo:</label>
            <input type="text" name="equipo_a" required class="col-12 col-m-6" value="{{equipo_a}}" {{~readonly}}>
            <label class="col-12 col-m-2 px-4">Score:</label>
            <input type="number" name="score_a" required class="col-12 col-m-2" value="{{score_a}}" {{~readonly}}>
        </div>
        {{if ~error_equipo_a}}
        <div class="row">
        <ul class="error col-12">
            {{foreach ~error_equipo_a}}
            <li class="error">{{this}}</li>
            {{endfor ~error_equipo_a}}
        </ul>
        </div>
        {{endif ~error_equipo_a}}
        <div class="row py-2 align-center">
            <label class="col-12 col-m-2 px-1">Equipo:</label>
            <input type="text" name="equipo_b" required class="col-12 col-m-6" value="{{equipo_b}}" {{~readonly}}>
            <label class="col-12 col-m-2 px-4">Score:</label>
            <input type="number" name="score_b" required class="col-12 col-m-2" value="{{score_b}}" {{~readonly}}>
        </div>
        {{if ~error_equipo_b}}
        <div class="row">
        <ul class="error col-12">
            {{foreach ~error_equipo_b}}
            <li class="error">{{this}}</li>
            {{endfor ~error_equipo_b}}
        </ul>
        </div>
        {{endif ~error_equipo_b}}
        <div class="row py-2 align-center">
            <label class="col-12 col-m-2 px-1">Resumen:</label>
            <textarea name="resumen" required class="col-12 col-m-12" {{~readonly}}>{{resumen}}</textarea>
        </div>
        <div class="row py-2 align-center my-2 flex-end">
            <input type="hidden" name="id" value="{{id}}">
            <input type="hidden" name="mode" value="{{~mode}}">
            <input type="hidden" name="xssToken" value="{{~xssToken}}">
            {{if ~editable}}
                <button type="submit" name="btnGuardar">Guardar</button>
            {{endif ~editable}}
            <button type="button" id="returnBtn" class="mx-4">Cancelar</button>
        </div>

    </form>
    {{endwith resultado}}
</section>
<section>
    <pre>{{prevalue}}</pre>
</section>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        document.getElementById("returnBtn").addEventListener("click", (e) => {
            e.preventDefault();
            e.stopPropagation();
            window.location.assign("index.php?page=Mnt-ResultList");
        });
    });
    </script>