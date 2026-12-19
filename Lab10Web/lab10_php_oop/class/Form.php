<?php
class Form
{
    private $fields = [];
    private $hidden = [];
    private $action;
    private $submit;
    private $hasFile = false;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [], $extra = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "number", "file"];
        if (!in_array($type, $allowed, true))
            $type = "text";
        if ($type === "file")
            $this->hasFile = true;

        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options,
            "value" => $extra["value"] ?? "",
            "required" => !empty($extra["required"])
        ];
    }

    public function addHidden($name, $value)
    {
        $this->hidden[$name] = $value;
    }

    private function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        $enctype = $this->hasFile ? ' enctype="multipart/form-data"' : '';
        echo '<form action="' . $this->e($this->action) . '" method="POST"' . $enctype . '>';

        foreach ($this->hidden as $name => $value) {
            echo '<input type="hidden" name="' . $this->e($name) . '" value="' . $this->e($value) . '">';
        }

        echo '<table class="form">';
        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $value = $field["value"];
            $req = $field["required"] ? " required" : "";

            echo '<tr><td><label>' . $this->e($field["label"]) . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . '>'
                        . $this->e($value) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string) $v === (string) $value) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string) $v === (string) $value) ? " checked" : "";
                        echo '<label><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $chk . $req . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $dipilih = is_array($value) ? array_map('strval', $value) : [];
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string) $v, $dipilih, true) ? " checked" : "";
                        echo '<label><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;

                case "date":
                    echo '<input type="date" name="' . $name . '" value="'
                        . $this->e($value) . '"' . $req . '>';
                    break;

                case "number":
                    echo '<input type="number" min="0" name="' . $name . '" value="'
                        . $this->e($value) . '"' . $req . '>';
                    break;

                case "file":
                    echo '<input type="file" name="' . $name . '"' . $req . '>';
                    break;

                default:
                    echo '<input type="text" name="' . $name . '" value="'
                        . $this->e($value) . '"' . $req . '>';
            }
            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit">'
            . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }

    /* ---------- Perlindungan CSRF ---------- */
    public static function token()
    {
        if (empty($_SESSION["csrf"])) {
            $_SESSION["csrf"] = bin2hex(random_bytes(32));
        }
        return $_SESSION["csrf"];
    }

    public static function verify()
    {
        $token = $_POST["csrf"] ?? "";
        if (!is_string($token) || empty($_SESSION["csrf"]) || !hash_equals($_SESSION["csrf"], $token)) {
            http_response_code(403);
            exit("Token CSRF tidak valid.");
        }
    }
}
?>