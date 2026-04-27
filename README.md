## Contributing Guide

Follow the steps below to fork the repository, add your project, and raise a pull request.

---

### 📁 Project Structure Requirement

- Each developer must add their project inside a **separate folder**
- Folder naming format:
  - `project_1`
  - `project_2`
  - `project_3`
  - or a meaningful name like `project-portfolio`, `project-ecommerce`
- Do **not** modify or overwrite existing project folders
- Keep all your project files inside your folder only

Example:
```
portfolio/
│
├── project_1/
├── project_2/
├── your-project-folder/
```

---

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
git checkout -b feature/your-project-name
```

---

### 5. Add Your Project

- Create a new folder inside the repo:
```bash
mkdir project_yourname
```

- Copy your complete project inside this folder

---

### 6. Commit Your Changes
```bash
git add .
git commit -m "Add: <your-project-name> project"
```

---

### 7. Sync with Latest Changes
```bash
git fetch upstream
git rebase upstream/main
```

---

### 8. Push Changes to Your Fork
```bash
git push origin feature/your-project-name
```

---

### 9. Create a Pull Request
- Go to your fork:
  https://github.com/<your-username>/portfolio
- Click **Compare & pull request**
- Add a clear title and description
- Submit the pull request

---

### Notes
- Each project must be inside its **own folder**
- Do not push files directly to the root directory
- Do not modify other developers' folders
- Write clear and meaningful commit messages
