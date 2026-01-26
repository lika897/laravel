<?php
    class Email
    {
        private string $to;
        private string $subject;
        private string $body;
        private array $cc;
        private array $attachments;

        public function __construct(
            string $to,
            string $subject,
            string $body = "",
            array $cc = [],
            array $attachments = []
        )
        {
            $this->to = $to;
            $this->subject = $subject;
            $this->body = $body;
            $this->cc = $cc;
            $this->attachments = $attachments;
        }

        public function getTo(): string
        {
            return $this->to;
        }

        public function getSubject(): string
        {
            return $this->subject;
        }

        public function getBody(): string
        {
            return $this->body;
        }

        public function getCc(): array
        {
            return $this->cc;
        }

        public function getAttachments(): array
        {
            return $this->attachments;
        }

        public function show(): void
        {
            echo "Recipient: {$this->to},<br> Email subject: {$this->subject}, <br>Email content: " . ($this->body ?: "the email is empty") . "<br>";

            echo !empty($this->cc) ? "Address:<br>" : "address not specified <br>";
            foreach ($this->cc as $cc){
                echo " - $cc<br>";
            }
            echo !empty($this->attachments) ? "File:<br>" : "file not specified <br>";
            foreach ($this->attachments as $file){
                echo " - $file<br>";
            }

        }
    }

    class EmailBuilder
    {
        private string $to;
        private string $subject;
        private string $body;
        private array $cc;
        private array $attachments;

        public function setTo(string $to): static
        {
            $this->to = $to;
            return $this;
        }

        public function setSubject(string $subject): static
        {
            $this->subject = $subject;
            return $this;
        }

        public function setBody(string $body): static
        {
            $this->body = $body;
            return $this;
        }

        public function setCc(string $cc): static
        {
            $this->cc[] = $cc;
            return $this;
        }

        public function setAttachments(string $file): static
        {
            $this->attachments[] = $file;
            return $this;
        }


        public function build(): Email
        {
            if (empty($this->to)) {
                throw new Exception("Enter the recipient");
            }

            if (empty($this->subject)) {
                throw new Exception("Enter the subject of the email");
            }

            return new Email(
                $this->to,
                $this->subject,
                $this->body,
                $this->cc,
                $this->attachments
            );
        }
    }

try {
        $email = new EmailBuilder()
            ->setTo("lika@mail.com")
            ->setSubject("Test")
            ->setBody("Text test")
            ->setCc("Lika1@mail.com")
            ->setCc("Lika2@mail.com")
            ->setAttachments("file1.pdf")
            ->setAttachments("file2.pdf")
            ->build();

        $email->show();


} catch (Exception $e){
        echo $e->getMessage();
}

?>

