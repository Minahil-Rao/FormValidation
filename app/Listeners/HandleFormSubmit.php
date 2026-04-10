<?php
namespace App\Listeners;

use App\Events\FormSubmitted;

class HandleFormSubmit {
    public function handle(FormSubmitted $event) {
        // You can log or process data here
        \Log::info('Form submitted: ', $event->data);
    }
}