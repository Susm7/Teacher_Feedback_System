// Confirm delete action
function confirmDelete() {
    return confirm("Are you sure you want to delete this feedback?");
}

// Validate feedback form before submission
function validateFeedback() {
    const rating = document.forms["feedbackForm"]["rating"].value;
    const comments = document.forms["feedbackForm"]["comments"].value;

    if (rating < 1 || rating > 5) {
        alert("Rating must be between 1 and 5");
        return false;
    }
    if (comments.trim() === "") {
        alert("Comments cannot be empty");
        return false;
    }
    return true;
}