# Version Control with Git and GitHub: Online Problems

These problems continue Section 8.13.

### Problem 8.4 Two Persons on One Page

**Problem.** Asha and Imran have copies of the same repository. Both change `contact.html` in different places. Imran sends his change first. Show the commands of Asha.

```text
$ git commit -am "Add the telephone number"
[main 68271fb] Add the telephone number
 1 file changed, 1 insertion(+), 1 deletion(-)
$ git push
To https://github.com/your-name/contact.git
 ! [rejected]        main -> main (fetch first)
error: failed to push some refs to 'https://github.com/your-name/contact.git'
hint: Updates were rejected because the remote contains work that you do not
hint: have locally. This is usually caused by another repository pushing to
hint: the same ref. If you want to integrate the remote changes, use
hint: 'git pull' before pushing again.
hint: See the 'Note about fast-forwards' in 'git push --help' for details.
```

The remote has a commit of Imran that Asha does not have. She brings it and repeats the command.

```text
$ git pull --no-rebase --no-edit
From https://github.com/your-name/contact
   50826be..0957fcd  main       -> origin/main
Auto-merging contact.html
Merge made by the 'ort' strategy.
 contact.html | 2 +-
 1 file changed, 1 insertion(+), 1 deletion(-)
$ git push
To https://github.com/your-name/contact.git
   0957fcd..9b62e45  main -> main
$ git log --oneline --graph
*   9b62e45 Merge branch 'main' of https://github.com/your-name/contact
|\
| * 0957fcd Add the hours
* | 68271fb Add the telephone number
|/
* 50826be Add the contact page
```

**Explanation.** The two changes are in different lines, so Git combines them without a conflict and creates a merge commit. The option `--no-rebase` selects a merge. Without it, a new installation of Git asks the user to choose a method once, for example with `git config --global pull.rebase false`. `--no-edit` accepts the usual message.

### Problem 8.5 Who Changed This Line?

**Problem.** The page `fees.html` shows a wrong amount. Find when it was changed and what it was before.

```text
$ git log --oneline -S "4500" -- fees.html
628b358 Update the fees page
$ git blame -s -L 2,2 fees.html
628b358d 2) <p>Tuition: Rs. 4500</p>
$ git show --format=%s HEAD~1
Update the fees page

diff --git a/fees.html b/fees.html
index f9dcc07..8cf2ab6 100644
--- a/fees.html
+++ b/fees.html
@@ -1,2 +1,2 @@
 <h1>Fees</h1>
-<p>Tuition: Rs. 5400</p>
+<p>Tuition: Rs. 4500</p>
```

**Explanation.** `git log -S` finds the commits in which the number of occurrences of a text changed. `git blame` gives, for each line, the commit that changed it last. `git show` displays the change: the earlier amount was 5400, and two digits were exchanged.
