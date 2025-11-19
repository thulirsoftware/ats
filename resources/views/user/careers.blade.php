@extends('layouts.app')

@section('content')
    <section class="career-section">
        @if(session('success'))
            <div class="toast-container position-fixed top-0 end-0 p-3">
                <div id="successToast" class="toast align-items-center text-bg-success border-0" role="alert"
                    aria-live="assertive" aria-atomic="true">
                    <div class="d-flex">
                        <div class="toast-body">
                            {{ session('success') }}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                            aria-label="Close"></button>
                    </div>
                </div>
            </div>
        @endif
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                var toastEl = document.getElementById('successToast');
                if (toastEl) {
                    var toast = new bootstrap.Toast(toastEl, { delay: 3000 });
                    toast.show();
                }
            });
        </script>

        <div class="career-container">
            <div class="career-text">
                <h1>
                    We’re more than a workplace <br />
                    We’re a community that grows together.
                </h1>
                <p>
                    Finding a fulfilling and rewarding career is a journey—and we’re here to
                    make it simpler for you. Our mission is to support you every step of the
                    way and create a work environment that’s inspiring, enjoyable, and
                    something you’ll be excited to be a part of every day.
                </p>
                <a href="{{ route('career.form') }}" class="btn">View Open Roles →</a>
            </div>

            <div class="career-image">
                <img src="{{ asset('images/mnxdev_team.svg') }}" alt="Team Illustration" />
            </div>
        </div>
    </section>

    <section class="job-board">
        <div class="job-board-summary">
            Jobs: <span>{{ $jobs->count() }}</span> | Locations:
            <span>{{ $jobs->pluck('location')->unique()->count() }}</span></span>
        </div>

        <div class="job-board-search">
            <input type="text" placeholder="Search positions" />
            <button>Search</button>
        </div>

        @foreach($jobs->groupBy('position_type') as $type => $groupedJobs)
            <h2 class="job-board-category">{{ ucfirst($type) }}</h2>

            @foreach($groupedJobs as $job)
                <div class="job-card" onclick="toggleJob(this)">
                    <div class="job-card-header">
                        <div class="job-card-info">
                            <h3>{{ $job->title }}</h3>
                            <p>{{ ucfirst($job->position_type) }} · <span class="location">{{ $job->location }}</span></p>
                        </div>
                        <div class="job-card-action">
                            <span class="arrow">➔</span>
                            <a href="{{ route('career.form', ['job_id' => $job->id]) }}" class="apply-btn">Apply Now</a>

                        </div>
                    </div>
                    <div class="job-card-body">

                        <div class="job-card-body">
                            @if(!empty($job->preferred_skills) && is_array($job->preferred_skills))
                                <div class="preferred-skills">
                                    <strong>Preferred Skills:</strong>
                                    <ul>
                                        @foreach($job->preferred_skills as $skill)
                                            <li>{{ $skill }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <h4>Description</h4>
                            <div class="description-content">
                                {!! $job->description !!}
                            </div>
                        </div>

                        @if(!$job->is_fresher)
                            <p>Experience: {{ $job->experience_start }} to {{ $job->experience_end }} years</p>
                        @else
                            <p>Fresher position</p>
                        @endif
                    </div>
                </div>
            @endforeach
        @endforeach
    </section>

    <script>
        function toggleJob(card) {
            card.classList.toggle("active");
        }
    </script>
@endsection