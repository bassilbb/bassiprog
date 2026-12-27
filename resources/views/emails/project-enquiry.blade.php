<x-mail::message>
# New project enquiry

**Name:** {{ $enquiry->name }}

**Company:** {{ $enquiry->company ?: 'Not provided' }}

**Email:** {{ $enquiry->email }}

**Phone:** {{ $enquiry->phone ?: 'Not provided' }}

**Service:** {{ $enquiry->service ?: 'Not selected' }}

**Budget:** {{ $enquiry->budget ?: 'Not provided' }}

**Timeline:** {{ $enquiry->timeline ?: 'Not provided' }}

**Project description**

{{ $enquiry->message }}
</x-mail::message>
