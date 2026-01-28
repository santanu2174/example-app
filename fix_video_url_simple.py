
file_path = r"c:\laragon\example-app\resources\views\frontened\section\course-details.blade.php"

with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

# Fix the URL to use asset()
old_string = 'data-video-url="{{ $lecture->url }}"'
new_string = 'data-video-url="{{ asset($lecture->url) }}"'

if old_string in content:
    content = content.replace(old_string, new_string)
    print("Updated dynamic video URLs to use asset()")
else:
    print("Could not find the target string to replace.")

with open(file_path, 'w', encoding='utf-8') as f:
    f.write(content)
