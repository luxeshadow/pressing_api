export default {
  getNearbyPressings: {
    description: "Retourne les pressings situés dans un rayon de 1 km",
    inputSchema: {
      type: "object",
      properties: {
        lat: { type: "number" },
        lng: { type: "number" }
      },
      required: ["lat", "lng"]
    },

    handler: async (input) => {
      const res = await fetch("http://localhost:8000/api/mcp/pressing-nearby", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          lat: input.lat,
          lng: input.lng,
          radius: 1
        })
      });

      return await res.json();
    }
  }
};
