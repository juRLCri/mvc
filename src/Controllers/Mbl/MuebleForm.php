<?php

namespace Controllers\Mbl;


use Exception;
use Controllers\PublicController;
use Views\Renderer;
use Dao\Muebles\DatosMuebles as MueblesDAO;
use Utilities\Site;
use Utilities\Validators;

const LIST_VIEW_URI = "index.php?page=Mbl-MuebleList";
const FORM_VIEW_URI = "index.php?page=Mbl-MuebleForm";
const FORM_VIEW_TEMPLATE = "mbl/form";

class MuebleForm extends PublicController
{
    private string $mode = "NAS";

    private array $modes = [
        "INS" => "Creando Nuevo Mueble",
        "UPD" => "Editar Mueble %s",
        "DEL" => "Eliminar Mueble %s",
        "DSP" => "Datos del Mueble %s"
    ];

    private array $mueble = [
        "id_mueble" => null,
        "tipo_mueble" => "",
        "material" => "",
        "color" => "",
        "precio" => 0,
        "cantidad_stock" => 0
    ];

    private $errors = [];


    public function run(): void
    {
        try {

            $this->getQueryParams();

            if ($this->isPostBack()) {

                $validado = $this->validarPostData();

                if ($validado) {
                    $this->procesarPost();
                }
            }

            $this->mostrarVista();
        } catch (Exception $ex) {

            error_log($ex->getMessage());

            Site::redirectToWithMsg(
                LIST_VIEW_URI,
                "Algo inesperado ocurrio, vuelva a intentar."
            );
        }
    }

    private function getQueryParams()
    {
        $this->mode = $_GET["mode"] ?? "NAS";

        if (!isset($this->modes[$this->mode])) {
            throw new Exception("Modo no adecuado");
        }


        if ($this->mode !== "INS") {

            $this->mueble["id_mueble"] = intval($_GET["id"] ?? 0);


            if ($this->mueble["id_mueble"] == 0) {

                throw new Exception("ID es invalido.");
            }


            $muebleFromDb = MueblesDAO::getById(
                $this->mueble["id_mueble"]
            );


            $this->mueble["tipo_mueble"] = $muebleFromDb["tipo_mueble"];
            $this->mueble["material"] = $muebleFromDb["material"];
            $this->mueble["color"] = $muebleFromDb["color"];
            $this->mueble["precio"] = $muebleFromDb["precio"];
            $this->mueble["cantidad_stock"] = $muebleFromDb["cantidad_stock"];
        }
    }

    private function validarPostData(): bool
    {

        $tmp_mode = $_POST["mode"] ?? "NAP";


        if (!isset($this->modes[$tmp_mode])) {

            throw new Exception("Error modo no es válido");
        }


        $tipo_mueble = $_POST["tipo_mueble"] ?? "";
        $material = $_POST["material"] ?? "";
        $color = $_POST["color"] ?? "";

        $precio = floatval($_POST["precio"] ?? "0");
        $cantidad_stock = intval($_POST["cantidad_stock"] ?? "0");



        if (Validators::IsEmpty($tipo_mueble)) {

            $this->addViewError(
                "Campo requiere de un valor",
                "tipo_mueble"
            );
        }


        if (Validators::IsEmpty($material)) {

            $this->addViewError(
                "Campo requiere de un valor",
                "material"
            );
        }


        if (Validators::IsEmpty($color)) {

            $this->addViewError(
                "Campo requiere de un valor",
                "color"
            );
        }

        $this->mueble["tipo_mueble"] = $tipo_mueble;
        $this->mueble["material"] = $material;
        $this->mueble["color"] = $color;
        $this->mueble["precio"] = $precio;
        $this->mueble["cantidad_stock"] = $cantidad_stock;

        return count($this->errors) <= 0;
    }

    private function procesarPost(): void
    {

        switch ($this->mode) {


            case "INS":

                if (
                    MueblesDAO::create(
                        $this->mueble["tipo_mueble"],
                        $this->mueble["material"],
                        $this->mueble["color"],
                        $this->mueble["precio"],
                        $this->mueble["cantidad_stock"]
                    ) > 0
                ) {

                    Site::redirectToWithMsg(
                        LIST_VIEW_URI,
                        "Mueble Creado Satisfactoriamente!!!!"
                    );
                } else {

                    $this->addViewError(
                        "No se pudo insertar nuevo registro"
                    );
                }

                break;

            case "UPD":

                if (
                    MueblesDAO::update(
                        $this->mueble["id_mueble"],
                        $this->mueble["tipo_mueble"],
                        $this->mueble["material"],
                        $this->mueble["color"],
                        $this->mueble["precio"],
                        $this->mueble["cantidad_stock"]
                    ) > 0
                ) {

                    Site::redirectToWithMsg(
                        LIST_VIEW_URI,
                        "Mueble Actualizado Satisfactoriamente!!!!"
                    );
                } else {

                    $this->addViewError(
                        "No se pudo actualizar registro"
                    );
                }

                break;



            case "DEL":

                if (
                    MueblesDAO::delete(
                        $this->mueble["id_mueble"]
                    ) > 0
                ) {

                    Site::redirectToWithMsg(
                        LIST_VIEW_URI,
                        "Mueble Eliminado Satisfactoriamente!!!!"
                    );
                } else {

                    $this->addViewError(
                        "No se pudo eliminar registro"
                    );
                }

                break;
        }
    }

    private function mostrarVista()
    {

        $dataView = [];


        $dataView["mode"] = $this->mode;


        $dataView["modeDsc"] =
            ($this->mode === "INS") ?

            $this->modes[$this->mode]

            :

            sprintf(
                $this->modes[$this->mode],
                $this->mueble["tipo_mueble"]
            );



        $dataView["mueble"] = $this->mueble;



        if (count($this->errors)) {

            foreach ($this->errors as $scope => $errors) {

                $dataView["error_" . $scope] = $errors;
            }
        }



        Renderer::render(
            FORM_VIEW_TEMPLATE,
            $dataView
        );
    }
    private function addViewError(
        $errormsg,
        $context = "global"
    ) {

        if (isset($this->errors[$context])) {

            $this->errors[$context][] = $errormsg;
        } else {

            $this->errors[$context] = [$errormsg];
        }
    }
}
