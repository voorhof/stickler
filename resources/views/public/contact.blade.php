@php use App\Settings\GeneralSettings; @endphp
<x-layouts.app>
    <section class="py-5">
        <div class="container-xl">
            <div class="row justify-content-center mb-5">
                <div class="col-auto">
                    <h1>CONTACT</h1>
                </div>
            </div>

            <div class="row justify-content-center mb-5">
                <div class="col-md ps-xl-5 mb-md-0 mb-5 ps-4">
                    <h2 class="mb-3">Contact details</h2>
                    <address class="lead">
                        <strong class="d-block fw-medium mb-1">
                            <x-icons.person />
                            {{ app(GeneralSettings::class)->contact_name }}
                        </strong>

                        <div class="mb-4">
                            <a
                                href="mailto:{{ app(GeneralSettings::class)->contact_email }}"
                                class="link-body-emphasis text-decoration-none"
                            >
                                {{ app(GeneralSettings::class)->contact_email }}
                            </a>
                            <br />
                            <a
                                href="tel:{{ str_replace(' ', '', app(GeneralSettings::class)->contact_phone) }}"
                                class="link-body-emphasis text-decoration-none"
                            >
                                {{ str_replace(' ', '', app(GeneralSettings::class)->contact_phone) }}
                            </a>
                        </div>

                        <div class="mb-4">
                            <strong class="d-block fw-medium mb-1">
                                <x-icons.building />
                                {{ app(GeneralSettings::class)->contact_company_name }}
                            </strong>

                            <span>{{ app(GeneralSettings::class)->contact_company_number }}</span>
                            <br />
                            <span>{{ app(GeneralSettings::class)->contact_address }}</span>
                            <br />
                            <span>{{ app(GeneralSettings::class)->contact_city }}</span>
                        </div>

                        <div class="d-flex align-items-center gap-4">
                            @if (app(GeneralSettings::class)->social_facebook)
                                <a
                                    href="{{ app(GeneralSettings::class)->social_facebook }}"
                                    target="_blank"
                                    class="h2 link-body-emphasis text-decoration-none m-0"
                                    aria-label="Facebook"
                                >
                                    <x-icons.facebook />
                                </a>
                            @endif

                            @if (app(GeneralSettings::class)->social_instagram)
                                <a
                                    href="{{ app(GeneralSettings::class)->social_instagram }}"
                                    target="_blank"
                                    class="h2 link-body-emphasis text-decoration-none m-0"
                                    aria-label="Instagram"
                                >
                                    <x-icons.instagram />
                                </a>
                            @endif

                            @if (app(GeneralSettings::class)->social_linkedin)
                                <a
                                    href="{{ app(GeneralSettings::class)->social_linkedin }}"
                                    target="_blank"
                                    class="h2 link-body-emphasis text-decoration-none m-0"
                                    aria-label="LinkedIn"
                                >
                                    <x-icons.linkedin />
                                </a>
                            @endif
                        </div>
                    </address>
                </div>

                @if (config('stickler.options.enable_contact_messages'))
                    <div class="col-md px-xl-5 order-md-first px-4">
                        @if (session('success'))
                            <div id="successAlert" class="pt-5">
                                <div class="alert alert-success fw-medium mt-3 text-center">
                                    {{ session('success') }}
                                </div>
                            </div>
                        @else
                            <h2 class="mb-4">Stel je vraag</h2>

                            <form action="{{ route('contact.store') }}" method="POST" class="c-contact-form">
                                <x-csrf-input />
                                <x-honeypot />

                                {{-- Name --}}
                                <div class="form-floating mb-3">
                                    <x-form.input-text
                                        id="nameInput"
                                        name="name"
                                        :value="old('name')"
                                        placeholder="{{ __('Name') }}"
                                        required
                                        maxlength="255"
                                        autocomplete="name"
                                        class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
                                        :describedBy="$errors->has('name') ? 'name_error' : null"
                                    />
                                    <x-form.input-label for="nameInput" :value="__('Name').' *'" />
                                    <x-form.input-error id="name_error" :message="$errors->first('name')" />
                                </div>

                                {{-- Email Address --}}
                                <div class="form-floating mb-3">
                                    <x-form.input-text
                                        type="email"
                                        id="emailInput"
                                        name="email"
                                        :value="old('email')"
                                        placeholder="{{ __('Email address') }}"
                                        required
                                        maxlength="255"
                                        autocomplete="email"
                                        class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                                        :describedBy="$errors->has('email') ? 'email_error' : null"
                                    />
                                    <x-form.input-label for="emailInput" :value="__('Email address').' *'" />
                                    <x-form.input-error id="email_error" :message="$errors->first('email')" />
                                </div>

                                {{-- Phone --}}
                                <div class="form-floating mb-3">
                                    <x-form.input-text
                                        id="phoneInput"
                                        name="phone"
                                        :value="old('phone')"
                                        placeholder="{{ __('Phone') }}"
                                        maxlength="28"
                                        autocomplete="tel"
                                        class="{{ $errors->has('phone') ? 'is-invalid' : '' }}"
                                        :describedBy="$errors->has('phone') ? 'phone_error' : null"
                                    />
                                    <x-form.input-label for="phoneInput" :value="__('Phone')" />
                                    <x-form.input-error id="phone_error" :message="$errors->first('phone')" />
                                </div>

                                {{-- Subject --}}
                                <div class="form-floating mb-3">
                                    <x-form.input-text
                                        id="subjectInput"
                                        name="subject"
                                        :value="old('subject')"
                                        placeholder="{{ __('Subject') }}"
                                        required
                                        maxlength="250"
                                        autocomplete="tel"
                                        class="{{ $errors->has('subject') ? 'is-invalid' : '' }}"
                                        :describedBy="$errors->has('subject') ? 'subject_error' : null"
                                    />
                                    <x-form.input-label for="subjectInput" :value="__('Subject').' *'" />
                                    <x-form.input-error id="subject_error" :message="$errors->first('subject')" />
                                </div>

                                <div class="form-floating mb-3">
                                    <textarea
                                        @class(['form-control c-contact-form__textarea', 'is-invalid' => $errors->has('message')])
                                        id="messageInput"
                                        name="message"
                                        placeholder="Jouw berichtje"
                                        required
                                        maxlength="2500"
                                    >{{ old('message') }}</textarea>
                                    <label for="messageInput">
                                        @lang('Message')
                                        <span class="opacity-50">*</span></label>
                                    @error('message')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button class="btn btn-primary" type="submit">@lang('Submit')</button>
                            </form>
                        @endif
                    </div>
                @endif
            </div>

            @if ($openingHours && config('stickler.options.enable_opening_hours'))
                <div class="row border-top pt-5">
                    <div class="col-md-auto ps-xl-5 ps-4">
                        <div class="card mb-5">
                            <div class="card-header">
                                <h2 class="h4 mb-0">
                                    <span
                                        @class([
                                            'text-success' => $openingHours->isOpen(),
                                            'text-danger' => ! $openingHours->isOpen(),
                                            'fs-3',
                                        ])
                                    >●</span>
                                    {{ __('filament-business-hours::filament-business-hours.navigation.label') }}
                                </h2>
                            </div>
                            <div class="card-body p-0">
                                <table class="mb-0 table">
                                    <tbody>
                                        @foreach ($weekdays as $day)
                                            @php
                                                $isToday = mb_strtolower($today->format('l')) === $day;
                                                $hoursForDay = $isToday ? $openingHours->forDate($today) : $openingHours->forDay($day);
                                            @endphp
                                            <tr @if ($isToday) class="table-active" @endif>
                                                <td>
                                                    <strong>{{ __('filament-business-hours::filament-business-hours.days.' . $day) }}</strong>
                                                    @if ($isToday)
                                                        <br />
                                                        <span class="badge bg-primary"
                                                            ><small
                                                                >{{ __('filament-query-builder::query-builder.operators.date.presets.today') }}</small
                                                            ></span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if (count($hoursForDay) > 0)
                                                        @foreach ($hoursForDay as $range)
                                                            <div>{{ $range->format('H:i', ' %s - %s ') }}</div>
                                                        @endforeach
                                                    @else
                                                        <span class="text-muted">{{ __('filament-business-hours::filament-business-hours.grid.closed') }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    @if ($specialOpeningHours)
                        <div class="col-md-auto">
                            <div class="card mb-5">
                                <div class="card-header">
                                    <h2 class="h4 mb-0">{{ __('Special closing times') }}</h2>
                                </div>
                                <div class="card-body p-0 pt-2">
                                    <ul class="list-group list-group-flush">
                                        @foreach ($specialOpeningHours as $exception)
                                            <li class="list-group-item">
                                                <div class="d-flex justify-content-between flex-wrap gap-2">
                                                    <strong>
                                                        {{ $exception['date']->format('d/m/Y') }}
                                                        @if ($exception['endDate'])
                                                            - {{ $exception['endDate']->format('d/m/Y') }}
                                                        @endif
                                                    </strong>

                                                    @if ($exception['recurring'])
                                                        <span class="badge bg-secondary">{{ __('Annually') }}</span>
                                                    @endif
                                                </div>

                                                @if ($exception['label'])
                                                    <div class="text-muted">{{ $exception['label'] }}</div>
                                                @endif

                                                @if (count($exception['hours']) > 0)
                                                    @foreach ($exception['hours'] as $range)
                                                        <div>{{ str_replace('-', ' - ', $range) }}</div>
                                                    @endforeach
                                                @else
                                                    <span class="text-muted">{{ __('filament-business-hours::filament-business-hours.grid.closed') }}</span>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>

    @push('scripts-body-bottom')
        <script>
            /* Disable submit button on form submit to prevent double submission */
            const contactForm = document.querySelector('.c-contact-form');

            if (contactForm) {
                contactForm.addEventListener('submit', function () {
                    const contactFormButton = contactForm.querySelector('button');
                    contactFormButton.disabled = true;
                });
            }

            /* Scroll to success message after form submit */
            const successAlert = document.getElementById('successAlert');

            if (successAlert) {
                successAlert.scrollIntoView();
            }
        </script>
    @endpush
</x-layouts.app>
