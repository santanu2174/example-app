import re

file_path = r"c:\laragon\example-app\resources\views\frontened\section\course-details.blade.php"

with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

# We need to find the previously modified line and update it to use asset()
# Previous pattern: data-video-url="{{ $lecture->url }}"
# New pattern: data-video-url="{{ asset($lecture->url) }}"

# Since we already modified the file, we search for the specific modified line.
search_pattern = r'data-video-url="{{ \$lecture->url }}"'
replacement_string = r'data-video-url="{{ asset($lecture->url) }}"'

if search_pattern in content:
    print("Pattern found, replacing...")
else:
    # If using regex search
    content = re.sub(search_pattern, replacement_string, content)


with open(file_path, 'w', encoding='utf-8') as f:
    f.write(content)
