FROM debian:11.11-slim

RUN apt-get update -y && \
    DEBIAN_FRONTEND=noninteractive apt-get install redis redis-server -y --no-install-recommends && \
    apt-get clean   && \
    rm -rf /var/lib/apt/lists/* 

# Start Redis server
CMD ["redis-server", "--protected-mode", "no"]
