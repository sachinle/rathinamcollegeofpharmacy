<?php

namespace App\Http\Controllers;

use App\Mail\CollegeFormSubmission;
use App\Models\FormSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class CollegeFormSubmissionController extends Controller
{
    private const NAME_REGEX = '/^[A-Za-z\s.\'-]+$/u';

    private const PHONE_REGEX = '/^(?=(?:\D*\d){10,15}\D*$)[0-9+\-\s()]+$/';

    private const ENROLLMENT_REGEX = '/^[A-Za-z0-9\/\-_\s]+$/';

    public function contact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120', 'regex:'.self::NAME_REGEX],
            'email' => ['required', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:'.self::PHONE_REGEX],
            'subject' => ['required', 'string', 'min:3', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ], $this->validationMessages());

        $phone = filled($validated['phone'] ?? null) ? trim($validated['phone']) : null;
        $fields = [
            'Name' => trim($validated['name']),
            'Email' => trim($validated['email']),
            'Phone' => $phone ?? 'Not provided',
            'Subject' => trim($validated['subject']),
            'Message' => trim($validated['message']),
        ];

        return $this->storeAndSendSubmission(
            request: $request,
            formKey: 'contact',
            formType: 'Contact enquiry',
            recipient: (string) config('college-pages.form_recipient'),
            attributes: [
                'name' => $fields['Name'],
                'email' => $fields['Email'],
                'phone' => $phone,
                'subject' => $fields['Subject'],
                'message' => $fields['Message'],
            ],
            fields: $fields,
            pageSlug: 'contact-us',
        );
    }

    public function alumniRegistration(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120', 'regex:'.self::NAME_REGEX],
            'enrollment_number' => ['required', 'string', 'min:3', 'max:60', 'regex:'.self::ENROLLMENT_REGEX],
            'batch' => ['required', 'string', 'min:2', 'max:60'],
            'year_of_leaving' => ['required', 'digits:4', 'integer', 'min:2020', 'max:2035'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'mobile' => ['required', 'string', 'max:30', 'regex:'.self::PHONE_REGEX],
            'designation' => ['nullable', 'string', 'max:500'],
            'address' => ['required', 'string', 'min:4', 'max:1000'],
        ], $this->validationMessages());

        $designation = filled($validated['designation'] ?? null) ? trim($validated['designation']) : null;
        $fields = [
            'Name' => trim($validated['name']),
            'Enrollment number' => trim($validated['enrollment_number']),
            'Batch' => trim($validated['batch']),
            'Year of leaving' => (string) $validated['year_of_leaving'],
            'Email' => trim($validated['email']),
            'Mobile' => trim($validated['mobile']),
            'Present designation and organization' => $designation ?? 'Not provided',
            'Address' => trim($validated['address']),
        ];

        return $this->storeAndSendSubmission(
            request: $request,
            formKey: 'alumni_registration',
            formType: 'Alumni registration',
            recipient: (string) config('college-pages.alumni_form_recipient'),
            attributes: [
                'name' => $fields['Name'],
                'email' => $fields['Email'],
                'phone' => $fields['Mobile'],
                'enrollment_number' => $fields['Enrollment number'],
                'batch' => $fields['Batch'],
                'year_of_leaving' => (int) $validated['year_of_leaving'],
                'designation' => $designation,
                'address' => $fields['Address'],
            ],
            fields: $fields,
            pageSlug: 'registration-form-5',
        );
    }

    public function alumniFeedback(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120', 'regex:'.self::NAME_REGEX],
            'enrollment_number' => ['required', 'string', 'min:3', 'max:60', 'regex:'.self::ENROLLMENT_REGEX],
            'batch' => ['required', 'string', 'min:2', 'max:60'],
            'year_of_leaving' => ['required', 'digits:4', 'integer', 'min:2020', 'max:2035'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'mobile' => ['required', 'string', 'max:30', 'regex:'.self::PHONE_REGEX],
            'address' => ['nullable', 'string', 'min:4', 'max:1000'],
            'suggestions' => ['required', 'string', 'min:10', 'max:5000'],
        ], $this->validationMessages());

        $address = filled($validated['address'] ?? null) ? trim($validated['address']) : null;
        $fields = [
            'Name' => trim($validated['name']),
            'Enrollment number' => trim($validated['enrollment_number']),
            'Batch' => trim($validated['batch']),
            'Year of leaving' => (string) $validated['year_of_leaving'],
            'Email' => trim($validated['email']),
            'Mobile' => trim($validated['mobile']),
            'Address' => $address ?? 'Not provided',
            'Suggestions' => trim($validated['suggestions']),
        ];

        return $this->storeAndSendSubmission(
            request: $request,
            formKey: 'alumni_feedback',
            formType: 'Alumni feedback',
            recipient: (string) config('college-pages.alumni_form_recipient'),
            attributes: [
                'name' => $fields['Name'],
                'email' => $fields['Email'],
                'phone' => $fields['Mobile'],
                'enrollment_number' => $fields['Enrollment number'],
                'batch' => $fields['Batch'],
                'year_of_leaving' => (int) $validated['year_of_leaving'],
                'address' => $address,
                'message' => $fields['Suggestions'],
            ],
            fields: $fields,
            pageSlug: 'feedback-form',
        );
    }

    /**
     * @return array<string, string>
     */
    private function validationMessages(): array
    {
        return [
            'name.regex' => 'Please enter a valid name using letters, spaces, dots, or hyphens only.',
            'phone.regex' => 'Please enter a valid phone number containing 10 to 15 digits.',
            'mobile.regex' => 'Please enter a valid mobile number containing 10 to 15 digits.',
            'enrollment_number.regex' => 'Enrollment number may only contain letters, numbers, slashes, hyphens, or underscores.',
            'year_of_leaving.digits' => 'Please enter a valid 4-digit year (e.g., 2027).',
            'year_of_leaving.min' => 'Year of leaving must be between 2020 and 2035.',
            'year_of_leaving.max' => 'Year of leaving must be between 2020 and 2035.',
            'message.min' => 'Please enter at least 10 characters in your message.',
            'suggestions.min' => 'Please enter at least 10 characters in your suggestions.',
        ];
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @param  array<string, string>  $fields
     */
    private function storeAndSendSubmission(
        Request $request,
        string $formKey,
        string $formType,
        string $recipient,
        array $attributes,
        array $fields,
        string $pageSlug,
    ): RedirectResponse {
        $destination = route('pages.show', $pageSlug);

        $submission = FormSubmission::create(array_merge($attributes, [
            'form_type' => $formKey,
            'recipient_email' => $recipient,
            'payload' => $fields,
            'mail_status' => 'pending',
            'ip_address' => $request->ip(),
        ]));

        if (in_array(config('mail.default'), ['log', 'array'], true)) {
            $submission->update([
                'mail_status' => 'not_configured',
            ]);

            return redirect($destination)
                ->withInput()
                ->with('form_error', 'Your submission has been saved, but email delivery is not configured yet. Please call admissions at +91 844 844 8909.');
        }

        try {
            Mail::to($recipient)
                ->send(new CollegeFormSubmission($formType, $fields));

            $submission->update([
                'mail_status' => 'sent',
                'emailed_at' => now(),
            ]);
        } catch (TransportExceptionInterface $exception) {
            report($exception);

            $submission->update([
                'mail_status' => 'failed',
                'mail_error' => $exception->getMessage(),
            ]);

            return redirect($destination)
                ->withInput()
                ->with('form_error', 'Your submission has been saved, but we could not deliver the email right now. Please call admissions at +91 844 844 8909.');
        }

        return redirect($destination)
            ->with('form_success', 'Thank you. Your submission has been saved and sent to Rathinam College of Pharmacy.');
    }
}
