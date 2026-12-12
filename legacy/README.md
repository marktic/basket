# Legacy code

Composer scans this directory using a classmap, independently of namespaces.
There are currently no package classes to move here: the controller unwraps
the ByTIC request before calling the existing cart action, preserving its
protected Symfony request property. Do not register this directory wholesale
as services. Keep original namespaces and FQCNs for any classes moved here.

| Component | Original FQCN | Replacement | Reason | Removal condition |
|-----------|---------------|-------------|--------|-------------------|
| None | — | — | No isolated legacy implementation identified | Remove the classmap when no compatibility code remains and the next breaking release permits it. |

See [the next-major checklist](../docs/NEXT_MAJOR.md).
