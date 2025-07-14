FROM debian:11.11-slim AS build

RUN apt-get update && apt-get install -y \
    curl ca-certificates   && \
    apt-get clean && rm -rf /var/lib/apt/lists/*

RUN curl -L https://github.com/google/cadvisor/releases/download/v0.49.2/cadvisor-v0.49.2-linux-amd64 -o /usr/bin/cadvisor && \
    chmod +x /usr/local/bin/cadvisor

FROM debian:11.11-slim 

COPY --from=build /usr/bin/cadvisor /usr/bin/cadvisor

CMD ["/usr/bin/cadvisor", "-port=8080"]