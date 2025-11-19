<div class="form-group mb-3 job-form-group">
    <label class="form-label">Job Title</label>
    <input type="text" name="title" value="{{ old('title', $job->title ?? '') }}" class="form-control job-form-input"
        required>
</div>

<div class="form-group mb-3 job-form-group">
    <label class="form-label">Position Type</label>
    <select name="position_type" class="form-control job-form-input" required>
        <option value="full-time" {{ (old('position_type', $job->position_type ?? '') == 'full-time') ? 'selected' : '' }}>Full-time</option>
        <option value="part-time" {{ (old('position_type', $job->position_type ?? '') == 'part-time') ? 'selected' : '' }}>Part-time</option>
    </select>
</div>
<div class="form-group mb-3 job-form-group">
    <label class="form-label">Preferred Skills</label>
    <select name="preferred_skills[]" class="form-control job-form-input select2-tags" multiple="multiple">
        @php
            $selectedSkills = old('preferred_skills', isset($job->preferred_skills) ? $job->preferred_skills : []);
        @endphp
        @foreach($selectedSkills as $skill)
            <option value="{{ $skill }}" selected>{{ $skill }}</option>
        @endforeach
    </select>
    <small class="form-text text-muted">Type and press enter to add new skills.</small>
</div>


<div class="form-group mb-3 job-form-group">
    <label class="form-label">Location</label>
    <input type="text" name="location" value="{{ old('location', $job->location ?? '') }}"
        class="form-control job-form-input" required>
</div>

<div class="form-group mb-3 job-form-group">
    <label class="form-label">Description</label>
    <textarea name="description" rows="5"
        class="form-control job-form-input text-area">{{ old('description', $job->description ?? '') }}</textarea>
</div>

<div class="form-group mb-3 job-form-group">
    <label class="form-label">Experience</label><br>
    <div class="form-check form-check-inline">
        <input type="radio" name="is_fresher" value="1" id="fresher" class="form-check-input" {{ old('is_fresher', $job->is_fresher ?? 1) == 1 ? 'checked' : '' }}>
        <label for="fresher" class="form-check-label">Fresher</label>
    </div>

    <div class="form-check form-check-inline">
        <input type="radio" name="is_fresher" value="0" id="experienced" class="form-check-input" {{ old('is_fresher', $job->is_fresher ?? 1) == 0 ? 'checked' : '' }}>
        <label for="experienced" class="form-check-label">Experienced</label>
    </div>
</div>

<div id="experience_fields" class="job-form-experience"
    style="display: {{ old('is_fresher', $job->is_fresher ?? 1) == 0 ? 'block' : 'none' }}">
    <div class="form-group mb-3 job-form-group">
        <label class="form-label">Experience Start Year</label>
        <input type="number" name="experience_start" value="{{ old('experience_start', $job->experience_start ?? '') }}"
            class="form-control job-form-input">
    </div>
    <div class="form-group mb-3 job-form-group">
        <label class="form-label">Experience End Year</label>
        <input type="number" name="experience_end" value="{{ old('experience_end', $job->experience_end ?? '') }}"
            class="form-control job-form-input">
    </div>
    <div class="form-group mb-3 job-form-group">
        <label class="form-label">Status</label>
        <select name="status" class="form-control job-form-input" required>
            <option value="active" {{ old('status', $job->status ?? '') == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ old('status', $job->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactive
            </option>
        </select>
    </div>
</div>
<script>
    $(document).ready(function () {
        $('input[name="is_fresher"]').on('change', function () {
            if ($('input[name="is_fresher"]:checked').val() == '0') {
                $('#experience_fields').slideDown(300);
            } else {
                $('#experience_fields').slideUp(300);
            }
        });
    });
</script>
<!-- CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function () {
        $('.select2-tags').select2({
            tags: true,
            tokenSeparators: [',', ' '],
            placeholder: "Type and add skills",
            width: '100%'
        });
    });
</script>