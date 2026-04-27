# Portfolio
Reference project by Simplestack Technologies.

## Contributing Guide

Follow the steps below to fork the repository, make changes, and raise a pull request.

### 1. Fork the Repository
Go to:
https://github.com/SimpleStackTechnologies/portfolio

Click the **Fork** button (top right) to create your copy.

---

### 2. Clone Your Fork
```bash
git clone https://github.com/<your-username>/portfolio.git
cd portfolio
```

---

### 3. Add Upstream Repository
```bash
git remote add upstream https://github.com/SimpleStackTechnologies/portfolio.git
git remote -v
```

---

### 4. Create a New Branch
```bash
git checkout -b feature/your-feature-name
```

---

### 5. Make Changes and Commit
```bash
git add .
git commit -m "Add: short description of your changes"
```

---

### 6. Sync with Latest Changes
```bash
git fetch upstream
git rebase upstream/main
```

---

### 7. Push Changes to Your Fork
```bash
git push origin feature/your-feature-name
```

---

### 8. Create a Pull Request
- Go to your fork:
  https://github.com/<your-username>/portfolio
- Click **Compare & pull request**
- Add a clear title and description
- Submit the pull request

---

### Notes
- Always create a new branch for your work
- Keep your fork updated with upstream changes
- Write clear and meaningful commit messages
