import { Server } from "@modelcontextprotocol/sdk/server/index.js";
import { StdioServerTransport } from "@modelcontextprotocol/sdk/server/stdio.js";

import pressingTools from "./tools/pressing.js";

const server = new Server(
  {
    name: "pressing-mcp-server",
    version: "1.0.0"
  },
  {
    tools: pressingTools
  }
);

server.connect(new StdioServerTransport());

console.log("🚀 MCP Server démarré avec succès");
