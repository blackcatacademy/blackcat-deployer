# BlackCat Deployer — Roadmap

## Stage 1 — Infrastructure modules (Terraform) (planned)
- Base modules for database/auth/monitoring, driven by `blackcat-config` profiles.
- Opinionated secure defaults (networking, IAM, secret backends, least privilege).

## Stage 2 — Helm charts (planned)
- Kubernetes deployment bundles (apps + optional monitoring stack).
- Secure ingress defaults and multi-tenant namespace templates.

## Stage 3 — Trust-gated rollouts (planned)
- Preflight: verify signed release integrity + Web3 trust kernel anchors before switching traffic.
- Rollout gates (prod): refuse activation if on-chain policy/attestation does not match the deployed state.
- Transaction outbox support: store pending trust-kernel transactions during RPC outages and replay once quorum returns.
- Support an out-of-band sentinel/guard deployment mode (separate container/host) for independent verification.

## Stage 4 — Installer integration
- `blackcat-installer` → `blackcat-deployer` pipeline (plan/apply).

## Stage 5 — AI flows
- Agent suggests deploy architecture and security tier presets.
