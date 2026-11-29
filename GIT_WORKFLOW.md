# Git workflow

Install Git and run in the project directory:

```bash
git init
git add .
git commit -m "Initial Wanderly project"
```

Create feature branches for work: `git switch -c feature/security`, commit focused changes, and merge after testing. Never commit SMTP credentials, JWT secrets, database passwords, uploads containing private data, or `.env` files. Add secrets to environment configuration and `.gitignore`.
