import re

file_path = r"c:\laragon\example-app\resources\views\frontened\section\course-details.blade.php"

with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

# Replace Stats
stats_pattern = r'<div class="curriculum-duration fs-15">.*?</div>'
stats_replacement = """<div class="curriculum-duration fs-15">
    <span class="curriculum-total__text mr-2"><strong class="text-black font-weight-semi-bold">Total:</strong> {{ $course->course_sections->count() }} sections</span>
    <span class="curriculum-total__hours"><strong class="text-black font-weight-semi-bold">Total hours:</strong> {{ $course->duration }}</span>
</div>"""

content = re.sub(stats_pattern, stats_replacement, content, count=1, flags=re.DOTALL)

# Replace Accordion
accordion_pattern = r'<div id="accordion" class="generic-accordion">.*?</div><!-- end generic-accordion -->'
accordion_replacement = """<div id="accordion" class="generic-accordion">
    @foreach($course->course_sections as $key => $section)
    <div class="card">
        <div class="card-header" id="headingOne{{ $section->id }}">
            <button class="btn btn-link d-flex align-items-center justify-content-between" data-toggle="collapse" data-target="#collapseOne{{ $section->id }}" aria-expanded="true" aria-controls="collapseOne{{ $section->id }}">
                <i class="la la-plus"></i>
                <i class="la la-minus"></i>
                {{ $section->section_title }}
                <span class="fs-15 text-gray font-weight-medium">{{ count($section->lectures) }} lectures</span>
            </button>
        </div><!-- end card-header -->
        <div id="collapseOne{{ $section->id }}" class="collapse {{ $loop->first ? 'show' : '' }}" aria-labelledby="headingOne{{ $section->id }}" data-parent="#accordion">
            <div class="card-body">
                <ul class="generic-list-item">
                    @foreach($section->lectures as $lecture)
                    <li>
                        <a href="#" class="d-flex align-items-center justify-content-between text-color" data-toggle="modal" data-target="#previewModal">
                            <span>
                                <i class="la la-play-circle mr-1"></i>
                                {{ $lecture->lecture_title }}
                                <span class="ribbon ml-2 fs-13">Preview</span>
                            </span>
                            <span>{{ $lecture->duration ?? '' }}</span>
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div><!-- end card-body -->
        </div><!-- end collapse -->
    </div><!-- end card -->
    @endforeach
</div><!-- end generic-accordion -->"""

content = re.sub(accordion_pattern, accordion_replacement, content, count=1, flags=re.DOTALL)

with open(file_path, 'w', encoding='utf-8') as f:
    f.write(content)
