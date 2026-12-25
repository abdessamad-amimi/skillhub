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

    private function condition($value, $regex)
    {
        return gettype($value) != "string" || !isset($value) || !preg_match($regex, $value);
    }

    public function validateIntitule($value)
    {
        if ($this->condition($value, $this->pattern->name) || strlen($value) < 5)
            throw new Exception("Saisir un intitule valid");
    }

    public function validateDescription($value)
    {
        if (!isset($value) || str_word_count(trim($value)) < 5)
            throw new Exception("Saisir une description valide");
    }

    public function validateDuree($value)
    {
        if ($this->condition($value, $this->pattern->int) || (int) $value <= 0)
            throw new Exception("Saisir une durée valide");
    }

    public function validatePrice($value)
    {
        if ($this->condition($value, $this->pattern->price) || (float) $value <= 0)
            throw new Exception("Saisir un prix valid");
    }

    public function validatePlaces($value)
    {
        if ($this->condition($value, $this->pattern->int) || (int) $value <= 0)
            throw new Exception("Saisir un nombre des places valid");
    }

    public function validatorSelects($select, $message)
    {
        if (!isset($select) || trim($select) === "")
            throw new Exception($message);
    }

    public function validateUrlImage($url)
    {
        if (!isset($url) || trim($url) === "")
            throw new Exception("Saisir un url d'une image");
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            throw new Exception("Invalid image URL");
        }

        $headers = @get_headers($url, true);

        if ($headers === false)
            throw new Exception("Impossible de vérifier cette image");

        $contentType = $headers['Content-Type'] ?? '';

        if (!str_starts_with($contentType, "image/"))
            throw new Exception("Saisir un lien valid");

        if (!str_contains($headers[0], "200")) {
            throw new Exception("L'image n'est pas accessible.");
        }
    }

    public function validateDate($value)
    {
        $today = new DateTime('today');
        $date = DateTime::createFromFormat('Y-m-d', $value);

        if ($date < $today)
            throw new Exception("La date ne doit pas être antérieure à aujourd'hui");
        if (!$date)
            throw new Exception("Saisir une date valide");
    }
}
