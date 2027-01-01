# Regression checklist

Use a disposable database and fictional accounts. Record the browser, commit, expected outcome and actual result. Save screenshots without credentials or personal information.

| Area | Steps and expected results |
| --- | --- |
| M01 | Register two residents. Duplicate emails and mismatched passwords should fail. Test a wrong password, then sign in, edit the profile and refresh. Changes should persist. |
| Access | A resident opening admindashboard.php should receive access denied. After logout, profile.php should redirect to login. An administrator should not be able to submit a resident report. |
| M02 | Submit a report with a JPG or PNG. Check its details and photo in Track Reports. Confirm a different resident cannot view it. Try six attachments and a file over 5 MB. Both should fail. Cancel a pending test report. |
| M03 | Submit two reports with the same category and location. Check the newer one for a possible duplicate. Search by ticket, filter by status, open View and add an action. Check the action and status history after refresh. |
| Final status | Move In Action to Resolved. Verify the report appears in Solved Reports, with no further status button. A repeated update must leave the timestamp and history unchanged. Cancelled reports do not count as resolved. |
| Public alerts | In a signed-out browser reload Home after each change. Pending and Under Review stay hidden. Verified and In Action appear. Resolved and Cancelled stay hidden. Check that at most five alerts appear with no private notes, exact addresses or resident details. |
| M04 | Compare a selected month and All months with known test records. Check an empty month and confirm the generated PDF matches the selected period. |
| Layout | On desktop and mobile check both hazard photos, the contact footer and the navigation. |

## Automated analytics checks

Run from the repository root using PHP CLI with PDO SQLite enabled. These checks use an in-memory database.

```powershell
C:\xampp\php\php.exe tests\M04.php
```
