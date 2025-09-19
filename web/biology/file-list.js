document.addEventListener('DOMContentLoaded', function() {
    const fileList = document.getElementById('fileList');
    // Read files directly from the current directory
    fetch('../list-files.php?category=biology')
        .then(response => response.json())
        .then(files => {
            fileList.innerHTML = ''; // Clear any existing content
            if (files.length === 0) {
                fileList.innerHTML = '<p>No files available</p>';
                return;
            }
            files.forEach(file => {
                const item = document.createElement('div');
                item.className = 'file-item';
                const link = document.createElement('a');
                link.href = `../view.php?category=biology&file=${encodeURIComponent(file)}`;
                link.textContent = file.replace(/\.[^/.]+$/, ""); // Remove file extension
                link.className = 'file-link';
                item.appendChild(link);
                fileList.appendChild(item);
            });
        })
        .catch(error => {
            console.error('Error:', error);
            fileList.innerHTML = '<p>Error loading files</p>';
        });
});