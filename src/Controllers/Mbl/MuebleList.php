<?php

namespace Controllers\Mbl;

use Controllers\PublicController;
use Views\Renderer;
use Dao\Muebles\DatosMuebles as MueblesDAO;

const MUEBLE_LIST_VIEW = 'mbl/lista';

class MuebleList extends PublicController
{

    public function run(): void
    {
        $muebles["muebles"] = MueblesDAO::getAll();

        Renderer::render(
            MUEBLE_LIST_VIEW,
            $muebles
        );
    }
}
