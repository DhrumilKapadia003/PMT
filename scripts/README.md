# PMT Dependency Audit Scripts

This directory contains automated scripts for performing dependency audits and security checks on the PMT project.

## Scripts Overview

### 1. `audit-dependencies.sh` (Linux/macOS)
Bash script for automated dependency auditing on Unix-like systems.

### 2. `audit-dependencies.ps1` (Windows)
PowerShell script for automated dependency auditing on Windows systems.

## Usage

### Linux/macOS
```bash
# Make the script executable
chmod +x scripts/audit-dependencies.sh

# Run the audit
./scripts/audit-dependencies.sh
```

### Windows
```powershell
# Run the audit
.\scripts\audit-dependencies.ps1

# Run with verbose output
.\scripts\audit-dependencies.ps1 -Verbose
```

## What the Scripts Do

1. **Check Prerequisites**: Verify npm is installed and accessible
2. **Run Security Audit**: Execute `npm audit` to identify vulnerabilities
3. **Apply Safe Fixes**: Run `npm audit fix` to automatically fix safe vulnerabilities
4. **Check Outdated Packages**: Identify packages with newer versions available
5. **Generate Reports**: Create detailed audit reports with recommendations
6. **Log Activities**: Maintain audit logs for tracking and compliance

## Output Files

The scripts generate the following files:

- `dependency-audit-YYYYMMDD.log`: Detailed audit log
- `dependency-audit-report-YYYYMMDD.md`: Comprehensive audit report
- Temporary files (automatically cleaned up)

## Report Contents

Each audit report includes:

- **Summary**: Total vulnerabilities by severity level
- **Vulnerabilities Found**: Detailed list of all security issues
- **Fixes Applied**: Actions taken to resolve vulnerabilities
- **Suggested Updates**: Recommendations for package updates
- **Recommendations**: Best practices and next steps

## Integration with CI/CD

### GitHub Actions Example
```yaml
name: Dependency Audit
on:
  schedule:
    - cron: '0 2 * * 1'  # Every Monday at 2 AM
  push:
    branches: [ main ]

jobs:
  audit:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v3
      - uses: actions/setup-node@v3
        with:
          node-version: '18'
      - run: npm ci
      - run: chmod +x scripts/audit-dependencies.sh
      - run: ./scripts/audit-dependencies.sh
      - uses: actions/upload-artifact@v3
        with:
          name: audit-report
          path: dependency-audit-report-*.md
```

### Azure DevOps Example
```yaml
trigger:
  branches:
    include:
    - main

schedules:
- cron: "0 2 * * 1"
  displayName: Weekly dependency audit
  branches:
    include:
    - main

pool:
  vmImage: 'ubuntu-latest'

steps:
- task: NodeTool@0
  inputs:
    versionSpec: '18.x'
  displayName: 'Install Node.js'

- script: |
    npm ci
    chmod +x scripts/audit-dependencies.sh
    ./scripts/audit-dependencies.sh
  displayName: 'Run dependency audit'

- task: PublishBuildArtifacts@1
  inputs:
    PathtoPublish: 'dependency-audit-report-*.md'
    ArtifactName: 'audit-report'
  displayName: 'Publish audit report'
```

## Security Best Practices

1. **Regular Audits**: Run audits weekly or after dependency updates
2. **Monitor Alerts**: Set up notifications for new vulnerabilities
3. **Review Reports**: Manually review audit reports for false positives
4. **Update Dependencies**: Keep packages updated to latest secure versions
5. **Document Changes**: Maintain records of security fixes applied

## Troubleshooting

### Common Issues

1. **npm not found**: Ensure Node.js and npm are installed
2. **Permission denied**: Make script executable (`chmod +x`)
3. **Registry errors**: Check npm registry configuration
4. **Network issues**: Verify internet connectivity for package downloads

### Getting Help

- Check the audit log file for detailed error messages
- Review the generated report for specific recommendations
- Consult npm documentation for package-specific issues

## Compliance

These scripts help maintain compliance with:
- OWASP dependency check requirements
- Security audit standards
- Development best practices
- Regulatory requirements for dependency management

---

**Note**: These scripts are designed for the PMT project and may need customization for other projects.

