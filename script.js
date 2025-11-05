// Function to show specific page
function showPage(pageId) {
    const pages = document.querySelectorAll('.page');
    pages.forEach(page => {
        page.classList.add('hidden');
    });

    const targetPage = document.getElementById(pageId);
    if (targetPage) {
        targetPage.classList.remove('hidden');
    }
}

// Ensure DOM content is fully loaded before adding event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Add event listeners to elements with data-page attribute
    document.body.addEventListener('click', function(event) {
        if (event.target.matches('[data-page]')) {
            event.preventDefault();
            const pageId = event.target.getAttribute('data-page');
            showPage(pageId);
        }
    });

    // Login form submission handler
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(event) {
            event.preventDefault();
            showPage('dashboardPage');
        });
    }


    // Crime Report form submission
    const crimeReportForm = document.getElementById('crimeReportForm');
    if (crimeReportForm) {
        crimeReportForm.addEventListener('submit', function(event) {
            event.preventDefault();
            alert('Crime Report Submitted!');
            showPage('dashboardPage');
        });
    }

    // Victims/Witnesses form submission
    const victimsForm = document.getElementById('victimsForm');
    if (victimsForm) {
        victimsForm.addEventListener('submit', function(event) {
            event.preventDefault();
            alert('Victim/Witness Info Submitted!');
            showPage('dashboardPage');
        });
    }

    // Suspects form submission
    const suspectsForm = document.getElementById('suspectsForm');
    if (suspectsForm) {
        suspectsForm.addEventListener('submit', function(event) {
            event.preventDefault();
            alert('Suspect Info Submitted!');
            showPage('dashboardPage');
        });
    }

    // Evidence form submission
    const evidenceForm = document.getElementById('evidenceForm');
    if (evidenceForm) {
        evidenceForm.addEventListener('submit', function(event) {
            event.preventDefault();
            alert('Evidence Info Submitted!');
            showPage('dashboardPage');
        });
    }

    // Crime Scenes form submission
    const crimeScenesForm = document.getElementById('crimeScenesForm');
    if (crimeScenesForm) {
        crimeScenesForm.addEventListener('submit', function(event) {
            event.preventDefault();
            alert('Crime Scene Info Submitted!');
            showPage('dashboardPage');
        });
    }

    // Officers form submission
    const officersForm = document.getElementById('officersForm');
    if (officersForm) {
        officersForm.addEventListener('submit', function(event) {
            event.preventDefault();
            alert('Officer information searched successfully!');
            showPage('dashboardPage');
        });
    }
});
