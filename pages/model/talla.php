<?php
class Talla
{
    private $codigo_talla;
    private $nombre_talla;

    public function __construct($codigo_talla, $nombre_talla)
    {
        $this->codigo_talla = $codigo_talla;
        $this->nombre_talla = $nombre_talla;
    }


    public function getCodigoTalla()
    {
        return $this->codigo_talla;
    }

    public function getNombreTalla()
    {
        return $this->nombre_talla;
    }


    public function setCodigoTalla($codigo_talla)
    {
        $this->codigo_talla = $codigo_talla;
    }

    public function setNombreTalla($nombre_talla)
    {
        $this->nombre_talla = $nombre_talla;
    }
}
