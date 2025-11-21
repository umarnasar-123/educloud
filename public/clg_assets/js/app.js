

function getACLProjects() {
    // Fetch Project Dropdown
    let url = location.origin+'/ums_hamdard/public'+'/fetch/assigned/project';
    if (location.origin !== 'http://localhost') {
        url = location.origin+'/fetch/assigned/project';
    }
    // console.log(location.origin)
    const project_dropdown = document.getElementById("projects_check");
    let option = document.createElement("option");

    fetch(url) // first step
        .then(response => response.json()) // second step
        .then(data => {

            data.forEach( (item, index)=>{

                let option = document.createElement("option");
                option.setAttribute('value', item['project_id']);

                let optionText = document.createTextNode(item['project']);
                option.appendChild(optionText);

                project_dropdown.appendChild(option);

            })
        })
        .catch(error => console.error(error))
}


function getACLFacluties() {
    // Fetch Project Dropdown
    let url = location.origin+'/ums_hamdard/public'+'/fetch/assigned/faculties';
    if (location.origin !== 'http://localhost') {
        url = location.origin+'/fetch/assigned/faculties';
    }
    // console.log(location.origin)
    const facluties_dropdown = document.getElementById("faculties_check");
    let option = document.createElement("option");

    fetch(url) // first step
        .then(response => response.json()) // second step
        .then(data => {

            // console.log(data);

            data.forEach( (item, index)=>{

                let option = document.createElement("option");
                option.setAttribute('value', item['faculty_id']);

                let optionText = document.createTextNode(item['faculty']);
                option.appendChild(optionText);

                facluties_dropdown.appendChild(option);

            } )
        })
        .catch(error => console.error(error))
}


function getACLPrograms() {
    // Fetch Project Dropdown
    let url = location.origin+'/ums_hamdard/public'+'/fetch/assigned/programs';
    if (location.origin !== 'http://localhost') {
        url = location.origin+'/fetch/assigned/programs';
    }
    // console.log(location.origin)
    const programs_dropdown = document.getElementById("programs_check");
    let option = document.createElement("option");

    fetch(url) // first step
        .then(response => response.json()) // second step
        .then(data => {

            data.forEach( (item, index)=>{

                let option = document.createElement("option");
                option.setAttribute('value', item['program_id']);

                let optionText = document.createTextNode(item['program_name']);
                option.appendChild(optionText);

                programs_dropdown.appendChild(option);

            } )
        })
        .catch(error => console.error(error))
}

