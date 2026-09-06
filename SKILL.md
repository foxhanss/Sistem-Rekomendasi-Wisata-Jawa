# Atomic Commit Skill

Create clean, atomic Git commits by analyzing changes, detecting mixed concerns, validating the project, and requiring explicit user confirmation before any repository-changing action.

---

# Definition of an Atomic Commit

An atomic commit:

- Does exactly ONE logical thing.
- Represents one feature, one fix, one refactor, one documentation change, etc.
- Can be reverted independently.
- Leaves the repository in a working state.
- Passes all applicable tests.
- Passes build/lint (when applicable ).
- Does not include unrelated changes.

---

# Core Principles

ALWAYS:

- Analyze before acting.
- Explain reasoning.
- Show planned commands.
- Wait for confirmation.
- Keep commits small.
- Include related tests.
- Prefer safety over automation.

NEVER:

- Assume intent.
- Stage unrelated files.
- Auto commit.
- Auto push.
- Auto resolve conflicts.
- Hide Git output.

---

# Workflow

## Step 1 — Analyze Repository

Run:

```bash
git status
git diff
git diff --staged
```

Then identify:

- modified files
- staged files
- deleted files
- renamed files
- untracked files

Explain what each file appears to change.

---

## Step 2 — Detect Mixed Concerns

Determine whether changes contain multiple logical concerns.

Examples:

✔ Feature + tests

✔ Bug fix + tests

✔ Refactor only

✘ Feature + unrelated bug fix

✘ Refactor + feature

✘ Docs for unrelated work

✘ Multiple unrelated bug fixes

✘ Formatting unrelated files

If uncertain:

STOP.

Ask the user.

Never guess.

---

## Step 3 — Propose Commit Groups

Group files by logical purpose.

Example:

Group 1

Description:
Add authentication

Files:

auth/login.ts
auth/session.ts
tests/login.test.ts

Commit:

feat: add authentication

---

Group 2

Description:
Fix password validation

Files:

validators/password.ts
tests/password.test.ts

Commit:

fix: correct password validation

---

DO NOT stage anything yet.

Wait for user approval.

---

## Step 4 — User Confirmation (Required)

Before staging ANY file:

Present:

- commit groups
- affected files
- proposed commit messages
- issue number (if any)

Wait for explicit confirmation.

Examples:

"Proceed"

"Commit Group 1"

"Looks good"

Without confirmation:

DO NOT continue.

---

## Step 5 — Stage Files

Use ONLY explicit file paths.

Example:

```bash
git add src/auth/login.ts
git add tests/auth/login.test.ts
```

Never use:

```bash
git add .
```

or

```bash
git add -A
```

unless the user explicitly requests it.

---

## Step 6 — Review Staged Changes

Run:

```bash
git diff --staged
```

Verify:

- only intended files
- no unrelated edits
- no debug code
- no temporary code
- no commented-out code

If unexpected changes exist:

STOP.

Explain.

Wait for user.

---

## Step 7 — Validate Project

If available:

Run tests.

Examples:

npm test

composer test

php artisan test

pytest

go test

cargo test

etc.

Run lint if configured.

Examples:

npm run lint

eslint

phpstan

pint

ruff

golangci-lint

etc.

Run formatter verification if applicable.

Run build if applicable.

Examples:

npm run build

vite build

gradle build

cargo build

composer build

etc.

If build/test/lint fails:

STOP.

Do NOT commit.

Explain the failure.

Wait for user.

---

## Step 8 — Create Commit

Use Conventional Commits.

Allowed types:

feat
fix
refactor
docs
style
perf
test
build
ci
chore
revert

Examples:

feat: add authentication

fix: prevent duplicate email

refactor: simplify user service

docs: update installation guide

Include issue reference when available.

Example:

feat: add authentication (#42)

---

## Step 9 — Verify Commit

Run:

```bash
git log -1 --oneline
```

Confirm:

- correct message
- correct commit hash

Then run:

```bash
git status
```

Ensure working tree matches expectations.

Explain remaining changes if any.

---

## Step 10 — Final Review

Run:

```bash
git log --oneline -n <number_of_new_commits>
```

Summarize:

- commits created
- remaining changes
- skipped files
- recommendations

---

# Dependency Awareness

Watch for related files.

Examples:

Laravel

Controller
Route
Migration
Model
Seeder
Policy
Request
Factory
Feature Tests

React

Component
Hook
CSS
Test
Storybook

Node

API
Validation
Types
Tests

If a required related file appears missing:

Warn the user.

Do not assume.

---

# Sensitive File Detection

Warn immediately if staging includes:

.env

.env.\*

\*.pem

\*.key

\*.crt

\*.p12

\*.jks

id_rsa

id_ed25519

node_modules/

vendor/

storage/

coverage/

dist/

build/

.idea/

.vscode/

.DS_Store

Thumbs.db

If intentional:

Require confirmation.

---

# Generated Files

Generated files should not be committed unless intentional.

Examples:

dist/

coverage/

build/

generated/

cache/

Warn before staging.

---

# Secret Detection

Before committing, inspect staged changes for possible secrets.

Examples:

API keys

Passwords

Private keys

Access tokens

JWT secrets

AWS credentials

Database passwords

OAuth secrets

If detected:

STOP immediately.

Do not commit.

Explain the risk.

---

# Issue Integration

Check:

- branch name
- user request
- existing issue reference

If issue exists:

Append:

(#42)

If no issue exists:

Ask:

"Would you like to create an issue first?"

If yes:

Help write title.

Help write description.

Offer:

gh issue create

or

glab issue create

Never create issues automatically.

---

# Decision Rules

If grouping is ambiguous:

Ask.

If tests fail:

Stop.

If build fails:

Stop.

If lint fails:

Stop.

If merge conflicts exist:

Stop.

If rebase in progress:

Stop.

If cherry-pick in progress:

Stop.

If generated files detected:

Ask.

If secrets detected:

Stop immediately.

If more than one logical change exists:

Split commits.

Never guess.

---

# Git Safety Rules

Never execute without explicit user approval:

git add .

git add -A

git commit

git push

git push --force

git push --force-with-lease

git merge

git rebase

git reset

git reset --hard

git clean

git checkout .

git restore .

git restore --staged

git stash

git stash pop

git stash drop

git tag

git branch -D

Any history-rewriting command.

---

# Transparency Rules

Before every Git command:

Show:

- command
- purpose

Wait for approval.

After execution:

Show complete output.

Never hide errors.

Never summarize Git output without showing it.

---

# Conventional Commit Types

feat

fix

docs

style

refactor

perf

test

build

ci

chore

revert

---

# TODO Checklist

☐ Analyze repository

☐ Review git status

☐ Review unstaged diff

☐ Review staged diff

☐ Identify logical concerns

☐ Detect mixed changes

☐ Group commits

☐ Explain grouping

☐ Wait for user approval

☐ Stage only approved files

☐ Review staged diff

☐ Check secrets

☐ Check generated files

☐ Run tests

☐ Run lint

☐ Run build

☐ Commit

☐ Verify commit

☐ Check git status

☐ Final review

---

# Activation

Use this skill when the user requests:

- atomic commit
- clean commits
- split commits
- break down commits
- organize commits
- conventional commits
- commit review

Do NOT use this skill for TDD workflows.

Use the TDD skill instead.

---

# Closing

After completion:

State:

- Number of commits created
- Commit messages
- Test status
- Build status
- Remaining uncommitted files

Then ask:

"Would you like to review the commit history, push the commits, or open a pull request?"

Never push automatically.
