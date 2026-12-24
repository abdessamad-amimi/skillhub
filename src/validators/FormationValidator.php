<?php

class FormationValidator
{

    private $pattern;

    public function __construct()
    {
        $this->pattern = new stdClass();
        $this->pattern->name = "/^[\p{L}\s]+$/u";
        $this->pattern->int = "/^[0-9]+$/";
        $this->pattern->price = "/^[0-9]+(\.[0-9]{1,2})?$/";
    }

    private function condition($value , $regex)
    {
        return gettype($value) != "string" || !isset($value) || !preg_match($regex, $value);
    }

    public function validateIntitule($value)
    {
        if ($this->condition($value , $this->pattern->name)) 
            return "Entrer un intitule valid";
        return true;
    }

    public function validateDescription($value)
    {
        if (!isset($value)) 
            return "Entrer une description valide";
        return true;
    }

    public function validateDuree($value)
    {
        if ($this->condition($value , $this->pattern->int) || (int) $value <= 0) 
            return "Entrer une durée valide";
        return true;
    }

    public function validatePrice($value)
    {
        if ($this->condition($value , $this->pattern->price) || (float) $value <= 0) 
            return "Entrer un prix valid";
        return true;
    }

    public function validatePlaces($value)
    {
        if ($this->condition($value , $this->pattern->int) || (int) $value <= 0)
            return "Entrer un nombre des places valid";
        return true;
    }

    public function validatorSelects($select , $message)
    {
        if(!isset($select) || $select = "")
            return $message;
        return true;
    }
}