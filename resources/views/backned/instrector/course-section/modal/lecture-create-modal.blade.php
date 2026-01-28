            <!-- Add Lecture Modal for this section -->
            <div class="modal fade" id="addLectureModal{{ $data->id }}" tabindex="-1" aria-labelledby="addLectureModalLabel{{ $data->id }}" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addLectureModalLabel{{ $data->id }}">Add Lecture</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('instructor.save-lecture') }}" method="POST">
                            @csrf
                            <input type="hidden" name="course_id" value="{{ $course->id }}">
                            <input type="hidden" name="section_id" value="{{ $data->id }}">
                            
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="lecture_title{{ $data->id }}" class="form-label">Lecture Title</label>
                                    <input type="text" class="form-control" id="lecture_title{{ $data->id }}" name="lecture_title" required>
                                </div>
                                <div class="mb-3">
                                    <label for="url{{ $data->id }}" class="form-label">Video URL</label>
                                    <input type="text" class="form-control" id="url{{ $data->id }}" name="url" oninput="showPreview(this.value, '{{ $data->id }}')">
                                    <div id="videoPreview{{ $data->id }}" class="mt-2" style="display:none;">
                                        <iframe width="100%" height="200" src="" frameborder="0" allowfullscreen></iframe>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="content{{ $data->id }}" class="form-label">Content</label>
                                    <textarea class="form-control" id="content{{ $data->id }}" name="content" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save Lecture</button>
                            </div>
                        </form>
                    </div>
            
            <script>
                function showPreview(url, id) {
                    let previewContainer = document.getElementById('videoPreview' + id);
                    let iframe = previewContainer.querySelector('iframe');
                    let embedUrl = '';
            
                    if (url.includes('youtube.com') || url.includes('youtu.be')) {
                        let videoId = url.split('v=')[1];
                        if(!videoId) {
                             videoId = url.split('/').pop();
                        }
                        // Handle additional parameters if present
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
