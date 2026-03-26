<?php
final class Persona
{
    private $nombre;

    /**
     * Constructor.
     * @param $nombre
     */
    public function __construct($nombre)
    {
        $this->nombre = $nombre;
    }
}
