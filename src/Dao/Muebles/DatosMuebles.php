<?php

namespace Dao\Muebles;

use Dao\Table;

/*
    id_mueble INT AUTO_INCREMENT PRIMARY KEY,
    tipo_mueble VARCHAR(50) NOT NULL,
    material VARCHAR(50),
    color VARCHAR(20),
    precio DECIMAL(10, 2),
    cantidad_stock INT
*/

class DatosMuebles extends Table
{

    public static function getAll(): array
    {
        $sqlstr = "SELECT * FROM DatosMuebles;";
        return self::obtenerRegistros($sqlstr, []);
    }

    public static function getById(int $id_mueble): array
    {
        $sqlstr = "SELECT * FROM DatosMuebles where id_mueble=:idmueble;";
        return self::obtenerUnRegistro($sqlstr, ["idmueble" => $id_mueble]);
    }

    public static function create(
        string $tipo_mueble,
        string $material,
        string $color,
        float $precio,
        int $cantidad_stock
    ) {

        $sqlIns = "insert into DatosMuebles (
            tipo_mueble, material, color, precio, cantidad_stock )
        values
            ( :tipo_mueble, :material, :color, :precio, :cantidad_stock);";

        $param = [
            "tipo_mueble" => $tipo_mueble,
            "material" => $material,
            "color" => $color,
            "precio" => $precio,
            "cantidad_stock" => $cantidad_stock
        ];

        return self::executeNonQuery($sqlIns, $param);
    }


    public static function update(
        int $id_mueble,
        string $tipo_mueble,
        string $material,
        string $color,
        float $precio,
        int $cantidad_stock
    ) {

        $sqlUpd = "update DatosMuebles set
            tipo_mueble = :tipo_mueble,
            material = :material,
            color = :color,
            precio = :precio,
            cantidad_stock = :cantidad_stock
            where id_mueble = :id_mueble;";


        $param = [
            "tipo_mueble" => $tipo_mueble,
            "material" => $material,
            "color" => $color,
            "precio" => $precio,
            "cantidad_stock" => $cantidad_stock,
            "id_mueble" => $id_mueble
        ];

        return self::executeNonQuery($sqlUpd, $param);
    }


    // HARD Delete
    public static function delete(int $id_mueble)
    {
        $sqlstr = "DELETE FROM DatosMuebles where id_mueble=:idmueble;";
        return self::executeNonQuery($sqlstr, ["idmueble" => $id_mueble]);
    }
}