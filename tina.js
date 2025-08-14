// JavaScript to handle section visibility and smooth scrolling
function showSection(sectionId) {
    // Hide all sections
    document.querySelectorAll('section').forEach(function(section) {
        section.style.display = 'none';
    });
    
    // Show the clicked section
    document.getElementById(sectionId).style.display = 'block';
}

// Initially show the home section
showSection('home');