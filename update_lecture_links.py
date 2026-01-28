import re

file_path = r"c:\laragon\example-app\resources\views\frontened\section\course-details.blade.php"

with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

# Replace Lecture Links to include data-video-url
# We are looking for the '<li>' loop inside the accordion.
# The previous script replaced the entire accordion, so we can target the <a> tag inside the loop again.

# Target the link anchor
# Regex to find: <a href="#" class="d-flex align-items-center justify-content-between text-color" data-toggle="modal" data-target="#previewModal">
# Replacement: <a href="#" class="d-flex align-items-center justify-content-between text-color" data-toggle="modal" data-target="#previewModal" data-video-url="{{ $lecture->url }}" data-lecture-title="{{ $lecture->lecture_title }}">

search_pattern = r'<a href="#" class="d-flex align-items-center justify-content-between text-color" data-toggle="modal" data-target="#previewModal">'
replacement_string = r'<a href="#" onclick="openPreviewModal(this)" class="d-flex align-items-center justify-content-between text-color" data-toggle="modal" data-target="#previewModal" data-video-url="{{ $lecture->url }}" data-lecture-title="{{ $lecture->lecture_title }}">'

content = content.replace(search_pattern, replacement_string)

# Inject JavaScript at the end of the section/file
script_code = """
<script>
    function openPreviewModal(element) {
        var videoUrl = element.getAttribute('data-video-url');
        var lectureTitle = element.getAttribute('data-lecture-title');
        
        var modal = document.getElementById('previewModal');
        var videoPlayer = modal.querySelector('video');
        var modalTitle = modal.querySelector('.modal-title');
        
        // Update Modal Title
        if(lectureTitle) {
            modalTitle.innerText = lectureTitle;
        }

        // Update Video Source
        if(videoUrl) {
           videoPlayer.src = videoUrl;
           videoPlayer.load();
           videoPlayer.play(); 
        }
    }
    
    // Reset video when modal is closed
    $('#previewModal').on('hidden.bs.modal', function () {
        var videoPlayer = document.getElementById('player');
        videoPlayer.pause();
        videoPlayer.currentTime = 0;
    });
</script>
"""

# Append script before @endsection
content = content.replace('@endsection', script_code + '\n@endsection')

with open(file_path, 'w', encoding='utf-8') as f:
    f.write(content)
