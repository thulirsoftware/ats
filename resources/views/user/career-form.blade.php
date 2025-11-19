@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="card shadow-lg border-0 rounded-4 animate__animated animate__fadeIn">
            <div class="card-body p-4">
                <h2 class="fw-bold text-center mb-4 text-primary">Candidate Application Form</h2>

                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="alert alert-danger animate__animated animate__shakeX">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>⚠ {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Success Message --}}
                @if(session('success'))
                    <div class="alert alert-success animate__animated animate__fadeInDown">
                        ✅ {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('candidate.store') }}" method="POST" enctype="multipart/form-data"
                    id="candidate-form">
                    @csrf
                    <div class="text-center mb-4">
                        <label for="resume" class="form-label fw-semibold d-block">Upload Resume</label>
                        <input type="file" name="resume" id="resume" class="form-control w-50 mx-auto rounded-3 shadow-sm"
                            accept=".pdf,.doc,.docx">
                        <small class="text-muted">Supported: PDF, DOC, DOCX</small>
                    </div>

                    <!-- Candidate Details -->
                    <h5 class="text-secondary mb-3">Personal Information</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold">Name</label>
                            <input type="text" name="name" id="name" class="form-control rounded-3 shadow-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" id="email" class="form-control rounded-3 shadow-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-semibold">Phone</label>
                            <input type="text" name="phone" id="phone" class="form-control rounded-3 shadow-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label for="date_of_birth" class="form-label fw-semibold">Date of Birth</label>
                            <input type="date" name="date_of_birth" id="date_of_birth"
                                class="form-control rounded-3 shadow-sm" required>
                        </div>
                        <div class="col-md-12">
                            <label for="address" class="form-label fw-semibold">Address</label>
                            <textarea name="address" id="address" rows="2"
                                class="form-control rounded-3 shadow-sm"></textarea>
                        </div>
                        <div class="col-md-4">
                            <label for="gender" class="form-label fw-semibold">Gender</label>
                            <select name="gender" id="gender" class="form-select rounded-3 shadow-sm" required>
                                <option value="">-- Select --</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="others">Others</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="linkedin_profile" class="form-label fw-semibold">LinkedIn Profile</label>
                            <input type="url" name="linkedin_profile" id="linkedin_profile"
                                class="form-control rounded-3 shadow-sm">
                        </div>

                        <div class="col-md-12">
                            <label for="skills" class="form-label fw-semibold">Skills</label>
                            <textarea name="skills" id="skills" rows="2"
                                class="form-control rounded-3 shadow-sm"></textarea>
                        </div>
                        @if($job)
                            <div class="form-group">
                                <label for="job_title">Applying for</label>
                                <input type="text" id="job_title" class="form-control" value="{{ $job->title }}" disabled>
                                <input type="hidden" name="job_id" value="{{ $job->id }}">
                            </div>
                        @endif
                    </div>

                    <!-- Education Section -->
                    <div class="mt-5">
                        <h5 class="text-secondary"> Education</h5>
                        <div id="education-container">
                            <div
                                class="education-entry border p-3 rounded-3 mb-3 shadow-sm animate__animated animate__fadeIn">
                                <div class="row g-3 align-items-end">
                                    <div class="col-md-3">
                                        <label class="form-label">Qualification</label>
                                        <input type="text" name="educations[0][qualification]"
                                            class="form-control rounded-3 shadow-sm" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Institute</label>
                                        <input type="text" name="educations[0][institute_name]"
                                            class="form-control rounded-3 shadow-sm" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Year of Passing</label>
                                        <input type="number" name="educations[0][year_of_passing]"
                                            class="form-control rounded-3 shadow-sm" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">GPA/Percentage</label>
                                        <input type="text" name="educations[0][gpa_percentage]"
                                            class="form-control rounded-3 shadow-sm">
                                    </div>
                                    <div class="col-md-1 text-end">
                                        <button type="button"
                                            class="btn btn-outline-danger btn-sm rounded-circle remove-education">✖</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" id="add-education" class="btn btn-outline-primary btn-sm mt-2">+ Add
                            Education</button>
                    </div>

                    <!-- Experience Section -->
                    <div class="mt-5">
                        <h5 class="text-secondary">Experience</h5>
                        <div class="mb-3">
                            <label class="form-label">Are you a fresher or experienced?</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="experience_status" id="fresher"
                                        value="fresher" checked>
                                    <label class="form-check-label" for="fresher">Fresher</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="experience_status" id="experienced"
                                        value="experienced">
                                    <label class="form-check-label" for="experienced">Experienced</label>
                                </div>
                            </div>
                        </div>


                        <div id="experience-section" style="display: none;">
                            <div id="experience-container">
                                <div
                                    class="experience-entry border p-3 rounded-3 mb-3 shadow-sm animate__animated animate__fadeIn">
                                    <div class="row g-3 align-items-end">
                                        <div class="col-md-3">
                                            <label class="form-label">Company</label>
                                            <input type="text" name="experiences[0][company]"
                                                class="form-control rounded-3 shadow-sm">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Job Role</label>
                                            <input type="text" name="experiences[0][job_role]"
                                                class="form-control rounded-3 shadow-sm">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Years</label>
                                            <input type="number" name="experiences[0][years_of_experience]"
                                                class="form-control rounded-3 shadow-sm" step="0.1">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Skills</label>
                                            <input type="text" name="experiences[0][skills]"
                                                class="form-control rounded-3 shadow-sm">
                                        </div>
                                        <div class="col-md-1 text-end">
                                            <button type="button"
                                                class="btn btn-outline-danger btn-sm rounded-circle remove-experience">✖</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="button" id="add-experience" class="btn btn-outline-primary btn-sm mt-2">+ Add
                                Experience</button>
                        </div>
                    </div>

                    <div class="mt-5 text-center">
                        <button type="submit" class="btn btn-success px-4 py-2 rounded-3 shadow"> Submit
                            Application</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- jQuery + Animate.css -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <style>
        body {
            background: #f4f6f9;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #4e73df;
            box-shadow: 0 0 6px rgba(78, 115, 223, 0.3);
        }

        h5 {
            border-left: 4px solid #4e73df;
            padding-left: 10px;
        }

        .btn-outline-primary:hover,
        .btn-outline-danger:hover {
            transform: scale(1.05);
            transition: 0.2s;
        }
    </style>

    <script>
        $(document).ready(function () {
            let educationIndex = 1;
            let experienceIndex = 1;

            function toggleExperienceSection() {
                if ($('#experienced').is(':checked')) {
                    $('#experience-section').slideDown().addClass("animate__fadeIn");
                    $('#experience-section').find('input').attr('required', true);
                } else {
                    $('#experience-section').slideUp(function () {
                        $(this).find('input').removeAttr('required').val('');
                        // ✅ Also remove all experience entries except the first template
                        $('#experience-container').html('');
                    });
                }
            }


            toggleExperienceSection();
            $('input[name="experience_status"]').change(toggleExperienceSection);

            $('#add-education').click(function () {
                let template = `
                                                <div class="education-entry border p-3 rounded-3 mb-3 shadow-sm animate__animated animate__fadeIn">
                                                    <div class="row g-3 align-items-end">
                                                        <div class="col-md-3"><label class="form-label">Qualification</label>
                                                            <input type="text" name="educations[${educationIndex}][qualification]" class="form-control rounded-3 shadow-sm" required>
                                                        </div>
                                                        <div class="col-md-3"><label class="form-label">Institute</label>
                                                            <input type="text" name="educations[${educationIndex}][institute_name]" class="form-control rounded-3 shadow-sm" required>
                                                        </div>
                                                        <div class="col-md-2"><label class="form-label">Year of Passing</label>
                                                            <input type="number" name="educations[${educationIndex}][year_of_passing]" class="form-control rounded-3 shadow-sm" required>
                                                        </div>
                                                        <div class="col-md-3"><label class="form-label">GPA/Percentage</label>
                                                            <input type="text" name="educations[${educationIndex}][gpa_percentage]" class="form-control rounded-3 shadow-sm">
                                                        </div>
                                                        <div class="col-md-1 text-end">
                                                            <button type="button" class="btn btn-outline-danger btn-sm rounded-circle remove-education">✖</button>
                                                        </div>
                                                    </div>
                                                </div>`;
                $('#education-container').append(template);
                educationIndex++;
            });

            $('#education-container').on('click', '.remove-education', function () {
                $(this).closest('.education-entry').addClass("animate__fadeOut").fadeOut(400, function () {
                    $(this).remove();
                });
            });

            $('#add-experience').click(function () {
                let template = `
                                                <div class="experience-entry border p-3 rounded-3 mb-3 shadow-sm animate__animated animate__fadeIn">
                                                    <div class="row g-3 align-items-end">
                                                        <div class="col-md-3"><label class="form-label">Company</label>
                                                            <input type="text" name="experiences[${experienceIndex}][company]" class="form-control rounded-3 shadow-sm" required>
                                                        </div>
                                                        <div class="col-md-3"><label class="form-label">Job Role</label>
                                                            <input type="text" name="experiences[${experienceIndex}][job_role]" class="form-control rounded-3 shadow-sm" required>
                                                        </div>
                                                        <div class="col-md-2"><label class="form-label">Years</label>
                                                            <input type="number" name="experiences[${experienceIndex}][years_of_experience]" class="form-control rounded-3 shadow-sm" step="0.1" required>
                                                        </div>
                                                        <div class="col-md-3"><label class="form-label">Skills</label>
                                                            <input type="text" name="experiences[${experienceIndex}][skills]" class="form-control rounded-3 shadow-sm">
                                                        </div>
                                                        <div class="col-md-1 text-end">
                                                            <button type="button" class="btn btn-outline-danger btn-sm rounded-circle remove-experience">✖</button>
                                                        </div>
                                                    </div>
                                                </div>`;
                $('#experience-container').append(template);
                experienceIndex++;
            });

            $('#experience-container').on('click', '.remove-experience', function () {
                $(this).closest('.experience-entry').addClass("animate__fadeOut").fadeOut(400, function () {
                    $(this).remove();
                });
            });
        });
    </script>
    <script>
        $('#resume').on('change', function () {
            let formData = new FormData();
            formData.append('resume', this.files[0]);
            formData.append('_token', '{{ csrf_token() }}');

            $.ajax({
                url: "{{ route('candidate.parseResume') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function () {
                    $('#resume').after('<div id="loading" class="text-primary mt-2">Extracting data...</div>');
                },
                success: function (res) {
                    $('#loading').remove();

                    // ✅ Autofill personal details
                    if (res.name) $('#name').val(res.name);
                    if (res.email) $('#email').val(res.email);
                    if (res.phone) $('#phone').val(res.phone);
                    if (res.skills) $('#skills').val(res.skills);

                    // ✅ Optional: Autofill LinkedIn if you decide to parse it later
                    if (res.linkedin) $('#linkedin_profile').val(res.linkedin);

                    // Debugging log
                    console.log("Extracted:", res);
                },
                error: function (xhr) {
                    $('#loading').remove();
                    console.error("Parse error:", xhr.responseText);
                    alert("Could not parse resume. Check console/logs.");
                }
            });
        });

    </script>
@endsection