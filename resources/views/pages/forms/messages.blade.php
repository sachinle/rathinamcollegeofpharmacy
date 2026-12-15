@if (session('form_success'))
    <p class="form-alert form-alert--success" role="status">{{ session('form_success') }}</p>
@endif

@if (session('form_error'))
    <p class="form-alert form-alert--error" role="alert">{{ session('form_error') }}</p>
@endif

@if ($errors->any())
    <p class="form-alert form-alert--error" role="alert">Please check the highlighted fields below and correct any errors before submitting.</p>
@endif
