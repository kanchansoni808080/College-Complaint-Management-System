const complaintForm = document.getElementById("complaintForm");

complaintForm.addEventListener("submit", function(event) {

    event.preventDefault();

    const name = document.getElementById("studentName").value.trim();
    const enrollment = document.getElementById("enrollment").value.trim();
    const category = document.getElementById("category").value;
    const priority = document.getElementById("priority").value;
    const subject = document.getElementById("subject").value.trim();
    const details = document.getElementById("details").value.trim();

    if (
        name === "" ||
        enrollment === "" ||
        category === "" ||
        priority === "" ||
        subject === "" ||
        details === ""
    ) {

        alert("Please fill all required fields.");
        return;
    }


    if (details.length < 15) {

        alert("Please provide more details about your complaint.");
        return;
    }


    // Generate temporary complaint ID
    const randomNumber =
        Math.floor(10000 + Math.random() * 90000);

    const complaintId =
        "CMP2026" + randomNumber;


    document.getElementById("generatedId").textContent =
        complaintId;


    document.getElementById("successPopup")
        .classList.add("active");


    // Store temporarily in browser
    const complaint = {

        id: complaintId,

        name: name,

        enrollment: enrollment,

        category: category,

        priority: priority,

        subject: subject,

        details: details,

        status: "Submitted",

        date: new Date().toLocaleDateString()

    };


    localStorage.setItem(
        complaintId,
        JSON.stringify(complaint)
    );


    complaintForm.reset();

});


/* ================= CLOSE POPUP ================= */

function closePopup() {

    document.getElementById("successPopup")
        .classList.remove("active");

}


/* ================= TRACK COMPLAINT ================= */

function trackComplaint() {

    const id =
        document.getElementById("complaintId")
        .value
        .trim();

    const result =
        document.getElementById("trackingResult");


    if (id === "") {

        result.innerHTML = `
            <div style="
                padding:15px;
                background:#fff1f1;
                color:#c92a2a;
                border-radius:10px;
            ">
                Please enter a complaint ID.
            </div>
        `;

        return;
    }


    const storedComplaint =
        localStorage.getItem(id);


    if (!storedComplaint) {

        result.innerHTML = `
            <div style="
                padding:15px;
                background:#fff1f1;
                color:#c92a2a;
                border-radius:10px;
            ">
                Complaint not found. Please check your Complaint ID.
            </div>
        `;

        return;
    }


    const complaint =
        JSON.parse(storedComplaint);


    result.innerHTML = `

        <div style="
            background:#f5f9ff;
            padding:20px;
            border-radius:12px;
            border:1px solid #dbe8f7;
        ">

            <strong>
                Complaint ID: ${complaint.id}
            </strong>

            <p style="margin-top:8px;">
                Category: ${complaint.category}
            </p>

            <p>
                Subject: ${complaint.subject}
            </p>

            <p>
                Date: ${complaint.date}
            </p>

            <div style="
                display:inline-block;
                margin-top:10px;
                padding:7px 14px;
                border-radius:20px;
                background:#e7f6ed;
                color:#16834e;
                font-size:12px;
                font-weight:700;
            ">

                ${complaint.status}

            </div>

        </div>

    `;

}


/* ================= CHARACTER COUNTER ================= */

const details =
    document.getElementById("details");

details.addEventListener("input", function() {

    if (details.value.length > 500) {

        details.value =
            details.value.substring(0, 500);

    }

});