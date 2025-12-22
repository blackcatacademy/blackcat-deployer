# BlackCat Deployer

Deployment orchestration for the BlackCat ecosystem (Terraform, Helm, multi-cloud).

Goal: "one command deploy" for stacks selected via module/AI workflow, while keeping ops tooling optional and isolated from runtime repos.

## CLI

This repo ships a `blackcat-cli` manifest (`blackcat-cli.json`). CLI behavior lives in `blackcat-cli`:

```bash
blackcat deployer --help
```
