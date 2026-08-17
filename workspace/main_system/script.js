/**
 * loadCourseDropdown()
 * ---------------------------------------------------------------
 * Fulfills the KEY REQUIREMENT: populates the CREATE/UPDATE form's
 * Course dropdown with live data fetched from the Microservice
 * System's API (running in a separate container on port 81).
 *
 * We call fetch_api.php (same server, same origin) instead of
 * hitting http://localhost:81 directly from the browser, so there
 * are no cross-origin/mixed-content headaches. fetch_api.php is
 * the one that internally proxies the request to the microservice
 * container.
 *
 * @param {string} selectId       id of the <select> to populate
 * @param {string} hiddenNameId   id of the hidden input storing the course name text
 * @param {number} [selectedId]   optional course_id to pre-select (used by update.php)
 */
async function loadCourseDropdown(selectId, hiddenNameId, selectedId = null) {
    const select = document.getElementById(selectId);
    const hiddenName = document.getElementById(hiddenNameId);

    try {
        const response = await fetch("fetch_api.php");
        if (!response.ok) throw new Error("Network response was not ok");
        const courses = await response.json();

        select.innerHTML = "";

        courses.forEach(course => {
            const option = document.createElement("option");
            option.value = course.id;
            option.textContent = `${course.course_code} - ${course.course_name}`;
            option.dataset.courseName = course.course_name;

            if (selectedId !== null && parseInt(course.id) === parseInt(selectedId)) {
                option.selected = true;
                hiddenName.value = course.course_name;
            }

            select.appendChild(option);
        });

        // Keep the hidden course_name field in sync whenever the
        // user changes the dropdown selection.
        select.addEventListener("change", () => {
            const chosen = select.options[select.selectedIndex];
            hiddenName.value = chosen.dataset.courseName || chosen.textContent;
        });

    } catch (err) {
        select.innerHTML = `<option value="">Could not load courses (is the microservice running?)</option>`;
        console.error("Error fetching courses from microservice:", err);
    }
}
