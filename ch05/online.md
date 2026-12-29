# HTML Forms: Online Programs

These programs continue Section 5.11.

### Program 5.4 Examination Form

**Problem.** Write an examination form that uses all the common controls: text, number, date, telephone, radio buttons, check boxes, selection lists, a file, a hidden field and buttons.

```html
<h1>Examination Form</h1>
<form action="exam.php" method="post" enctype="multipart/form-data">
  <input type="hidden" name="session" value="2027-summer">
  <fieldset>
    <legend>Candidate</legend>
    <p><label>Name: <input name="name" required></label></p>
    <p><label>Roll number: <input name="roll" required></label></p>
    <p><label>Date of birth: <input type="date" name="dob" required></label></p>
    <p><label>Mobile: <input type="tel" name="mobile" pattern="[6-9][0-9]{9}"
      title="Ten digits, beginning with 6, 7, 8 or 9" required></label></p>
  </fieldset>
  <fieldset>
    <legend>Examination</legend>
    <p>Type:
      <label><input type="radio" name="kind" value="regular" checked> Regular</label>
      <label><input type="radio" name="kind" value="backlog"> Backlog</label></p>
    <p><label>Semester:
      <input type="number" name="semester" min="1" max="8" required></label></p>
    <p><label>Centre:
      <select name="centre">
        <option>Srinagar</option>
        <option>Jammu</option>
      </select></label></p>
    <p><label for="subjects">Subjects:</label><br>
      <select id="subjects" name="subject[]" multiple size="4" required>
        <option value="CS-501">Computer Networks</option>
        <option value="CS-502">Database Systems</option>
        <option value="CS-503">Web Technologies</option>
        <option value="CS-504">Operating Systems</option>
      </select></p>
  </fieldset>
  <fieldset>
    <legend>Documents</legend>
    <p><label>Photograph: <input type="file" name="photo" accept="image/*" required></label></p>
    <p><label><input type="checkbox" name="declared" value="yes" required>
      The information given is true</label></p>
  </fieldset>
  <p><button>Submit</button> <button type="reset">Clear</button></p>
</form>
```

**Browser View**

![Examination form with groups for the candidate, the examination and the documents](figures/s04.png)

**Explanation.** The form contains files, so it needs `post` and `multipart/form-data`. The list of subjects has the attribute `multiple`; several subjects are selected with the Ctrl key. PHP receives them all only if the name ends with `[]` (Section 17.2). The session is sent in a hidden field, and the server must check it again.

### Program 5.5 Assignment Upload Form

**Problem.** Write a form by which a student uploads an assignment in PDF and, if needed, several images.

```html
<h1>Upload an Assignment</h1>
<form action="assignment.php" method="post" enctype="multipart/form-data">
  <p><label>Roll number: <input name="roll" required></label></p>
  <p><label>Assignment:
    <select name="number" required>
      <option value="">Select</option>
      <option value="1">1. HTML pages</option>
      <option value="2">2. Forms</option>
    </select></label></p>
  <p><label>Report (PDF, at most 2 MB):
    <input type="file" name="report" accept="application/pdf" required></label></p>
  <p><label>Images (optional, several allowed):
    <input type="file" name="images[]" accept="image/*" multiple></label></p>
  <p><button>Upload</button></p>
</form>
```

**Browser View**

![Upload form with roll number, a list of assignments, a file box for the PDF and a file box for images](figures/s05.png)

**Explanation.** `accept` helps the user to find the correct file, but the server must check the type and the size (Section 17.7). The limit of 2 MB is stated in the page, because HTML has no attribute for the size of a file.
