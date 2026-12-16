# Git Workflow & Branch Protection

- **Never commit or push directly to `main` or `master`.** These branches represent protected production/release states.
- Before staging or committing any changes, check the active branch using `git branch --show-current`.
- If you are on `main` or `master`, create and switch to a new feature or fix branch first (e.g., `git checkout -b feat/<short-description>` or `git checkout -b fix/<short-description>`).
- Never force-push (`git push --force` or `-f`) to any branch without explicit user confirmation.
