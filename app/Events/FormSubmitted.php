<?php
namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

class FormSubmitted {
    use Dispatchable;

    public $data;

    public function __construct($data) {
        $this->data = $data;
    }
}