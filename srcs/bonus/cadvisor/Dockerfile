FROM debian:11.11-slim AS build

# Install dependencies
RUN apt-get update && apt-get install -y \
    curl git make gcc tar wget ca-certificates && \
    apt-get clean && rm -rf /var/lib/apt/lists/*

# Install Go manually
ENV GOLANG_VERSION=1.21.0
ENV GOPATH=/go
ENV PATH=$PATH:/usr/local/go/bin:$GOPATH/bin

RUN curl -fsSL https://golang.org/dl/go${GOLANG_VERSION}.linux-amd64.tar.gz | tar -C /usr/local -xz

# Install go-bindata
RUN go install github.com/kevinburke/go-bindata/go-bindata@v3.24.0

# Clone and build cAdvisor
WORKDIR /go/src/github.com/google/
RUN git clone https://github.com/google/cadvisor.git

WORKDIR /go/src/github.com/google/cadvisor
RUN make build


FROM debian:11.11-slim AS cadvisor

# Set correct working directory so CMD works
WORKDIR /go/src/github.com/google/cadvisor/_output


COPY --from=build /go/src/github.com/google/cadvisor/_output/cadvisor cadvisor

EXPOSE 8080

CMD ["./cadvisor"]

