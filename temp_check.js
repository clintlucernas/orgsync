
function toggleTimelineDetails() {
    const timelineDetails = document.getElementById('timelineDetails');
    if (timelineDetails) {
        if (timelineDetails.style.display === 'none') {
            timelineDetails.style.display = 'block';
        } else {
            timelineDetails.style.display = 'none';
        }
    }
}

