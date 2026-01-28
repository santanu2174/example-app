<!-- Edit Lecture Modal -->
<div class="modal fade" id="editLectureModal{{ $lecture->id }}" tabindex="-1" aria-labelledby="editLectureModalLabel{{ $lecture->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editLectureModalLabel{{ $lecture->id }}">Edit Lecture</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('instructor.update-lecture') }}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{ $lecture->id }}">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="lecture_title{{ $lecture->id }}" class="form-label">Lecture Title</label>
                        <input type="text" class="form-control" id="lecture_title{{ $lecture->id }}" name="lecture_title" value="{{ $lecture->lecture_title }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="url{{ $lecture->id }}" class="form-label">Video URL</label>
                        <input type="text" class="form-control" id="url{{ $lecture->id }}" name="url" value="{{ $lecture->url }}" oninput="showPreviewEdit(this.value, '{{ $lecture->id }}')">
                        <div id="videoPreviewEdit{{ $lecture->id }}" class="mt-2" style="display:none;">
                            <iframe width="100%" height="200" src="" frameborder="0" allowfullscreen></iframe>
                        </div>
                        <script>
                            // Auto-load preview when modal opens
                            document.addEventListener('DOMContentLoaded', function() {
                                var url = document.getElementById('url{{ $lecture->id }}').value;
                                if(url) {
                                    showPreviewEdit(url, '{{ $lecture->id }}');
                                }
                            });
                        </script>
                    </div>
                    <div class="mb-3">
                        <label for="content{{ $lecture->id }}" class="form-label">Content</label>
                        <textarea class="form-control" id="content{{ $lecture->id }}" name="content" rows="3">{{ $lecture->content }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>

        <script>
            function showPreviewEdit(url, id) {
                let previewContainer = document.getElementById('videoPreviewEdit' + id);
                let iframe = previewContainer.querySelector('iframe');
                let embedUrl = '';
        
                if (url.includes('youtube.com') || url.includes('youtu.be')) {
                    let videoId = url.split('v=')[1];
                    if(!videoId) {
                         videoId = url.split('/').pop();
                    }
                    if(videoId && videoId.includes('&')){
                        videoId = videoId.split('&')[0];
                    }
                     if(videoId && videoId.includes('?')){
                        videoId = videoId.split('?')[0];
                    }

                    if(videoId){
                         embedUrl = 'https://www.youtube.com/embed/' + videoId;
                    }
                   
                } else if (url.includes('vimeo.com')) {
                    let videoId = url.split('/').pop();
                     if(videoId){
                        embedUrl = 'https://player.vimeo.com/video/' + videoId;
                     }
                }
        
                if (embedUrl) {
                    iframe.src = embedUrl;
                    previewContainer.style.display = 'block';
                } else {
                    previewContainer.style.display = 'none';
                    iframe.src = '';
                }
            }
        </script>
    </div>
</div>