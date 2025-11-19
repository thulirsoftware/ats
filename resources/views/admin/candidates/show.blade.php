@extends('layouts.admin')

@section('content')
    <section class="candidate-show-tab">
        <div class="row">
            <div class="col-9">
                <div class="candidate-tabs-container">
                    <!-- Top Tabs -->
                    <ul class="nav nav-tabs candidate-tabs" id="candidateTab" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" id="overview-tab" data-bs-toggle="tab"
                                data-bs-target="#overview" type="button" role="tab">Overview</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="resume-tab" data-bs-toggle="tab" data-bs-target="#resume"
                                type="button" role="tab">Resume</button>
                        </li>
                        <!-- <li class="nav-item">
                                                                                                                <button class="nav-link" id="scorecard-tab" data-bs-toggle="tab" data-bs-target="#scorecard" type="button"
                                                                                                                    role="tab">Scorecard</button>
                                                                                                            </li> -->
                        <li class="nav-item">
                            <button class="nav-link" id="messages-tab" data-bs-toggle="tab" data-bs-target="#messages"
                                type="button" role="tab">Messages</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="notes-tab" data-bs-toggle="tab" data-bs-target="#notes"
                                type="button" role="tab">Activity</button>
                        </li>

                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content candidate-tab-content mt-3">
                        <div class="tab-pane fade show active" id="overview" role="tabpanel">

                            <div class="overview-profile-wrapper">
                                <h3>
                                    <center>Applied for {{ $candidate->job->title }}</center>
                                </h3>

                                <!-- Header Section -->
                                <div class="overview-header-container animate-header">
                                    <div class="overview-basic-info">
                                        <h2>{{ $candidate->name }}</h2>
                                        <p>{{ $candidate->email }}</p>
                                        <p>{{ $candidate->phone }}</p>
                                    </div>
                                </div>

                                <!-- Main Content -->
                                <div class="overview-main-content animate-content">

                                    <!-- Left Side: Personal Details -->
                                    <div class="overview-left">
                                        <div class="overview-section-box">
                                            <h3>Personal Details</h3>
                                            <ul>
                                                <li><span>Date of Birth:</span> {{ $candidate->date_of_birth }}</li>
                                                <li><span>Address:</span> {{ $candidate->address ?? 'Not provided' }}</li>
                                                <li><span>Gender:</span> {{ ucfirst($candidate->gender) }}</li>
                                            </ul>
                                        </div>

                                        <div class="overview-section-box">
                                            <h3>Additional Info</h3>
                                            <ul>
                                                <li><span>LinkedIn:</span>
                                                    @if($candidate->linkedin_profile)
                                                        <a href="{{ $candidate->linkedin_profile }}" target="_blank">View
                                                            Profile</a>
                                                    @else
                                                        Not provided
                                                    @endif
                                                </li>
                                                <li><span>Skills:</span> {{ $candidate->skills ?? 'Not provided' }}</li>
                                            </ul>
                                        </div>
                                    </div>

                                    <!-- Right Side: Education & Experience -->
                                    <div class="overview-right">

                                        <div class="overview-section-box">
                                            <h3>Education</h3>
                                            @foreach($candidate->educations as $education)
                                                <div class="overview-detail-card">
                                                    <h4>{{ $education->qualification }}</h4>
                                                    <p><strong>Institute:</strong> {{ $education->institute_name }}</p>
                                                    <p><strong>Year:</strong> {{ $education->year_of_passing }}</p>
                                                    <p><strong>GPA:</strong> {{ $education->gpa_percentage ?? 'Not provided' }}
                                                    </p>
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="overview-section-box">
                                            <h3>Experience</h3>
                                            @if($candidate->experiences->count() > 0)
                                                @foreach($candidate->experiences as $experience)
                                                    <div class="overview-detail-card">
                                                        <h4>{{ $experience->company }}</h4>
                                                        <p><strong>Job Role:</strong> {{ $experience->job_role }}</p>
                                                        <p><strong>Years:</strong> {{ $experience->years_of_experience }}</p>
                                                        <p><strong>Skills:</strong> {{ $experience->skills ?? 'Not provided' }}</p>
                                                    </div>
                                                @endforeach
                                            @else
                                                <p>Fresher</p>
                                            @endif
                                        </div>

                                    </div>

                                </div>

                            </div>
                        </div>



                        <div class="tab-pane fade" id="resume" role="tabpanel">
                            <div class="candidate-overview-card">
                                <h3>Resume</h3>

                                @if($candidate->resume)
                                    <div class="resume-viewer">
                                        <iframe src="{{ asset('storage/' . $candidate->resume) }}" frameborder="0"></iframe>
                                    </div>
                                @else
                                    <p>No resume uploaded.</p>
                                @endif
                            </div>
                        </div>



                        <div class="tab-pane fade" id="messages" role="tabpanel">
                            <div class="candidate-mail-form-container">

                                <h3>Send Email to {{ $candidate->name }}</h3>

                                @if(session('success'))
                                    <div class="alert alert-success">{{ session('success') }}</div>
                                @endif

                                @if($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form action="{{ route('admin.candidates.sendMail', $candidate->id) }}" method="POST">
                                    @csrf

                                    <div class="form-group">
                                        <label for="subject">Subject</label>
                                        <input type="text" name="subject" id="subject" value="{{ old('subject') }}"
                                            class="form-control" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="message">Message</label>
                                        <textarea name="message" id="message" rows="6" class="form-control"
                                            required>{{ old('message') }}</textarea>
                                    </div>

                                    <button type="submit" class="btn btn-primary">Send Email</button>
                                </form>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="notes" role="tabpanel">
                            <div class="candidate-card p-3">

                                <!-- Existing Remarks -->
                                <h5 class="mb-3 d-flex justify-content-between align-items-center">
                                    Update Status
                                    <!-- Button trigger modal -->
                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#addRemarkModal">
                                        Add Status
                                    </button>
                                </h5>

                                @forelse($candidate->remarks as $remark)

                                    <div class="card mb-3 shadow-sm rounded">
                                        <div class="card-body">
                                            <h6 class="card-title">
                                                <span class="badge bg-secondary">
                                                    {{ $remark->interviewRound->name ?? 'N/A' }}
                                                </span>
                                                <small
                                                    class="text-muted float-end">{{ $remark->created_at->format('d M Y') }}</small>
                                            </h6>
                                            <p class="card-text">{{ $remark->remarks }}</p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">Interviewer:
                                                    {{ $remark->interviewer_name ?? 'N/A' }}</small>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="alert alert-info">No activity available for this candidate yet.</div>
                                @endforelse

                            </div>
                        </div>

                        <!-- Add Remark Modal -->
                        <div class="modal fade" id="addRemarkModal" tabindex="-1" aria-labelledby="addRemarkModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('candidates.remarks.store', $candidate->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="addRemarkModalLabel">Add New Activity</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <!-- Interview Round Dropdown -->
                                            <div class="mb-3">
                                                <label for="round_id" class="form-label">Interview Round</label>
                                                <select name="round_id" id="round_id" class="form-select" required>
                                                    <option value="">Select Round</option>
                                                    @foreach($rounds as $round)
                                                        <option value="{{ $round->id }}">{{ $round->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <!-- Interviewer Name -->
                                            <div class="mb-3">
                                                <label for="interviewer_name" class="form-label">Interviewer Name</label>
                                                <input type="text" name="interviewer_name" id="interviewer_name"
                                                    class="form-control" placeholder="Enter name">
                                            </div>
                                            <!-- Remarks -->
                                            <div class="mb-3">
                                                <label for="remarks" class="form-label">Remarks</label>
                                                <textarea name="remarks" id="remarks" rows="4" class="form-control"
                                                    placeholder="Write the remarks here..."></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Add Remark</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>




                        <div class="tab-pane fade" id="activity" role="tabpanel">
                            <div class="candidate-card">⚡ Activity Timeline Content Here</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-3">
                <div class="applicant-status-section">
                    <h4>Applicant Status</h4>

                    @php
                        // Interview rounds from DB, sorted by display_order
                        // $rounds is passed from controller
                        $currentStage = $candidate->current_round_id ?? null; // Assuming stage stores round id or similar
                    @endphp

                    <div class="ats-progress-vertical">
                        <div class="ats-progress-line"></div>
                        <div class="ats-progress-line-fill"></div>

                        @foreach($rounds as $round)
                            <div class="ats-progress-step 
                                                                        {{ $round->id == $currentStage ? 'active' : '' }} 
                                                                        {{ $round->display_order < optional($rounds->firstWhere('id', $currentStage))->display_order ? 'completed' : '' }} 
                                                                        stage-{{ $round->id }}">
                                <div class="ats-progress-circle"></div>
                                <div class="ats-progress-label">{{ $round->name }}</div>
                            </div>
                        @endforeach
                    </div>

                    <script>
                        document.addEventListener("DOMContentLoaded", function () {
                            const steps = document.querySelectorAll('.ats-progress-step');
                            const lineFill = document.querySelector('.ats-progress-line-fill');

                            let activeIndex = 0;
                            steps.forEach((step, i) => {
                                if (step.classList.contains('active')) activeIndex = i;
                            });

                            const percent = (activeIndex / (steps.length - 1)) * 100;
                            lineFill.style.height = percent + "%";

                            // If last stage → change color
                            if (steps[activeIndex] && steps[activeIndex].classList.contains('stage-disqualified')) {
                                lineFill.style.background = "#dc3545";
                            }
                        });
                    </script>
                </div>






            </div>
        </div>


    </section>

@endsection