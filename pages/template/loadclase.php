<?php
spl_autoload_register("Cargar");

function Cargar($class)
{
    $route_app = $_SERVER["REQUEST_URI"];

    if (str_contains($route_app, "view")) {
        $route = "../../model/";
    } else if (str_contains($route_app, "controller")) {
        $route = "../model/";
    }

    $file = $route . $class . ".php";

    include_once($file);
}
