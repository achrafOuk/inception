#!/bin/bash

# Create FTP user and set password
RUN useradd -m "$FTP_USER"  && echo "$FTP_USER:$FTP_PASSWORD" | chpasswd

chown -R $FTP_USER:$FTP_USER /home/$FTP_USER

exec vsftpd
