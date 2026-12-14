# BSc IT Portfolio

A structured portfolio of academic coursework and software projects. Coursework is grouped by year and semester; ResHub is kept as a separate full-stack project.

## Repository structure

```text
BSc-IT-Portfolio/
├── 1st Year Content/
│   ├── Semester 1/
│   └── Semester 2/
├── 2nd Year Content/
│   ├── Semester 1/
│   ├── Semester 2/
│   └── Additional Practice/
├── 3rd Year Content/
│   ├── Semester 1/
│   └── Semester 2/
├── ResHub/
│   ├── backend/
│   ├── frontend/
│   └── docs/
├── prepare_portfolio.ps1
└── README.md
```

## Add coursework from this PC

Open PowerShell in the repository root (the folder containing this README) and run:

```powershell
powershell -ExecutionPolicy Bypass -File .\prepare_portfolio.ps1
```

The script copies the coursework from the source folders previously specified for this portfolio into the matching year/semester/subject folders. It does not copy the 3rd Year Semester 2 C# Programming 742 archive again because that project is already in this repository. PHP practice is listed under `2nd Year Content/Additional Practice/` because its source location was supplied without a semester.

## ResHub

ResHub is the full-stack accommodation project in `ResHub/`. See `ResHub/README.md` for setup and deployment information. For Vercel, use `ResHub/frontend` as the project root. For Render, use `ResHub/render.yaml` as the Blueprint configuration file.

## Notes

- Review all files before publishing. Remove passwords, API keys, `.env` files, database dumps containing personal data, and private credentials.
- Keep assignment names and original files intact unless you have a reason to rename them.
- Add a short README to substantial projects explaining the goal, technologies, features, and your contribution.
