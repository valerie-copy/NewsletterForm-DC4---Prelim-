<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Validation\Rule;

class NewsletterForm extends Component
{
    public $name = '';
    public $email = '';
    public $successMessage = '';

    protected $rules = [
        'name' => 'required|min:3',
        'email' => 'required|email',
    ];

    /**
     * This method is a Livewire lifecycle hook that is called whenever a public
     * property is updated by the user's input.
     * We'll use this to clear the success message.
     */
    public function updated($propertyName)
    {
        // Clear the success message as soon as the user starts typing again.
        $this->reset('successMessage');

        // Validate the property as the user types.
        $this->validateOnly($propertyName);

        // Run the custom domain validation only if the email property is being updated.
        if ($propertyName === 'email' && $this->email) {
            $this->validateEmailDomain();
        }
    }

    /**
     * This is a private method to perform the custom email domain validation.
     */
    private function validateEmailDomain()
    {
        if (!preg_match('/@(gmail\.com|yahoo\.com)$/i', $this->email)) {
            $this->addError('email', 'Gmail or Yahoo emails are only allowed.');
        } else {
            $this->resetErrorBag('email');
        }
    }

    /**
     * This method is called when the user submits the form.
     */
    public function subscribe()
    {
        // Validate all properties using the predefined rules.
        $this->validate();

        // Perform the custom email domain validation on submission.
        $this->validateEmailDomain();

        // Check if there are any errors in the error bag and return early if so.
        if ($this->getErrorBag()->has('email')) {
            return;
        }

        // Normally you'd save to the database here...

        // Set the success message to be displayed.
        $this->successMessage = "You have successfully subscribed!";

        // Reset the form fields after a successful submission.
        $this->reset(['name', 'email']);
    }

    /**
     * The render method returns the view for the component.
     */
    public function render()
    {
        return view('livewire.newsletter-form');
    }
}
