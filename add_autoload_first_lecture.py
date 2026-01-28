
file_path = r"c:\laragon\example-app\resources\views\frontened\section\course-details.blade.php"

with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

# Find the script section and add auto-load functionality for first lecture
old_script = """<script>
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
</script>"""

new_script = """<script>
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

    // Auto-load first lecture video on page load
    $(document).ready(function() {
        var firstLecture = document.querySelector('[data-video-url]');
        if(firstLecture) {
            var firstVideoUrl = firstLecture.getAttribute('data-video-url');
            var firstLectureTitle = firstLecture.getAttribute('data-lecture-title');
            
            var videoPlayer = document.getElementById('player');
            var modalTitle = document.querySelector('#previewModalTitle');
            
            if(firstVideoUrl && videoPlayer) {
                videoPlayer.src = firstVideoUrl;
                videoPlayer.load();
            }
            
            if(firstLectureTitle && modalTitle) {
                modalTitle.innerText = firstLectureTitle;
            }
        }
    });
</script>"""

content = content.replace(old_script, new_script)

with open(file_path, 'w', encoding='utf-8') as f:
    f.write(content)

print("Added auto-load functionality for first lecture video")
