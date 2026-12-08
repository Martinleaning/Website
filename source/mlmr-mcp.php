<?php
// Public, read-only MCP transport. Deliberately does not load shop/customer context.
define('MLMR_MCP_ENTRY', true);
require __DIR__.'/modules/mlmraiaccessibility/mcp-server.php';
mlmr_mcp_http();
