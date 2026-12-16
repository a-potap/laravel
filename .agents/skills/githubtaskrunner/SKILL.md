---
name: githubtaskrunner
description: Fetch a task from GitHub Projects Ready, clarify requirements, implement changes on a new branch, create a PR, and move the task to 'In review'.
---

# githubtaskrunner

## Rules

- Always use the configured **GitHub MCP** tools to interact with the project specified in the Configuration section above.
- Never commit directly to `main` or `master`.
- If the task requirements are ambiguous, **stop and ask the user clarifying questions** before writing any code.
- Move task to `In review` when task is done

## Configuration

- **Owner/Org**: `a-potap`
- **Repository**: `laravel`
- **Project Number**: `1`
- **Base Branch**: `main`

## Usage

Use this skill when starting work on a new task from the project board.

## Steps

1. **Fetch Task**: Using GitHub MCP, query Project #`1` owned by `a-potap` to find the top task in the `Ready` column. Read the full issue description and comments.
2. **Clarify Requirements**: Analyze the task details. If anything is unclear, ask the user specific questions and wait for confirmation.
3. **Prepare Workspace**:
    - Move the task on Project #`1` from `Ready` to `In Progress`.
    - Pull the latest `main` branch
4. **Create new branch**: Checkout a new branch (e.g., `feat/issue-123-short-description`).
5. **Implement Task**: Write the code changes and tests following repository conventions.
6. **Verify Changes**: Run tests and linters to ensure everything passes.
7. **Commit & Push**: Commit changes referencing the issue (`feat: description (#123)`) and push to GitHub.
8. **Create Pull Request**: Open a PR against `main` via GitHub MCP with `Closes #123` in the description.
9. **Update Board**: Move the task on Project #`1` from `In Progress` to `In review` and share the PR link.
