FROM node:22-bookworm-slim
WORKDIR /app
COPY node/package.json ./
RUN npm install --omit=dev --no-audit --no-fund
COPY node/ ./
RUN npm run check && node --input-type=module -e "import ejs from 'ejs'; import fs from 'node:fs'; for(const f of fs.readdirSync('views')) ejs.compile(fs.readFileSync('views/'+f,'utf8'));"
USER node
EXPOSE 8000
HEALTHCHECK --interval=30s --timeout=5s --start-period=30s CMD node -e "fetch('http://127.0.0.1:8000/health/').then(r=>process.exit(r.ok?0:1)).catch(()=>process.exit(1))"
CMD ["node","server.mjs"]
