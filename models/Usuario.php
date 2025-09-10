<?php

class Usuario
{
    public $nombre;
    public $username;
    public $password;
    public $email;
    public $telefono;

    /**
     * Valida los datos ingresados para el inicio de sesión
     * @return array
     */
    public function validarLogin()
    {
        $errores = [];
        if (!$this->username) {
            $errores[] = "El nombre de usuario es obligatorio";
        }
        if (!$this->password) {
            $errores[] = "El password es obligatorio";
        }
        return $errores;
    }


    public function login()
    {
        return true;
    }

    /**
     * Sincroniza los atributos de la clase con los valores del arreglo.
     * Ejemplo de uso:
     * ```
     * php
     * $data = ['nombre' => 'Alex', 'email' => 'prueba@test.pe', 'telefono' => '6559222'];
     * $usuario->sincronizar($data);
     * ```
     * 
     */
    public function sincronizar($args = [])
    {
        foreach ($args as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }
}

class Registro
{
    public $nombre;
    public $email;
    public $telefono;
    public $username;
    public $password;

    /**
     * Valida los datos para el registro de un nuevo usuario
     * @return array Array de errores de validación
     */
    public function validarRegistro()
    {
        $errores = [];

        if (!$this->nombre) {
            $errores[] = "Debe ingresar su Nombre";
        }

        if (!$this->email) {
            $errores[] = "Debe ingresar su Correo Electrónico";
        }

        if (!$this->telefono) {
            $errores[] = "Debe ingresar su Numero de Teléfono";
        }

        if (!$this->username) {
            $errores[] = "Debe ingresar un Nombre de Usuario (ejemplo: Kelmer19, Jhennifer5)";
        }

        if (!$this->password) {
            $errores[] = "Debe ingresar una Contraseña";
        }

        return $errores;
    }

    public function registrar()
    {
        return true;
    }

    public function sincronizar($args = [])
    {
        foreach ($args as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = trim($value);
            }
        }
    }
}
