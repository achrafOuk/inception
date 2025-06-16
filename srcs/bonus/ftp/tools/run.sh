#!/bin/bash

# Create FTP user and set password
RUN useradd -m "$FTP_USER" &&  echo "$FTP_USER:$FTP_PASSWRD" | chpasswd

exec /usr/sbin/vsftpd /etc/vsftpd.conf
